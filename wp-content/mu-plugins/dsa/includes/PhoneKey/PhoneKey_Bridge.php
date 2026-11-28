<?php

namespace DSA\PhoneKey;

use DSA\Commerce\Cart_Payload_Service;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class PhoneKey_Bridge {
	/** The signed-in subscriber may reuse their own pending contact without turning it into proof. */
	public static function own_form_contact(): array {
		$id = get_current_user_id(); $user = $id ? get_userdata( $id ) : null; if ( ! $user ) return [];
		$first = (string) get_user_meta( $id, 'first_name', true ) ?: (string) get_user_meta( $id, 'billing_first_name', true );
		$last = (string) get_user_meta( $id, 'last_name', true ) ?: (string) get_user_meta( $id, 'billing_last_name', true );
		$phone = function_exists( 'pk_user_phone' ) ? (string) \pk_user_phone( $id ) : '';
		return [ 'name'=>trim( $first . ' ' . $last ) ?: \DSA\Discussion\Public_Identity::current_name(), 'first_name'=>$first, 'last_name'=>$last, 'email'=>(string) $user->user_email ?: (string) get_user_meta( $id, 'billing_email', true ), 'phone'=>$phone ?: (string) get_user_meta( $id, 'billing_phone', true ) ];
	}

	/** New contacts become pending native Subscribers. Existing accounts/factors/roles/sessions are never changed. */
	public static function register_form_subscriber( array $contact ): void {
		if ( get_current_user_id() || ! function_exists( 'pk_create_user_for_identifier' ) || ! function_exists( 'pk_find_user' ) || ! get_role( 'subscriber' ) ) return;
		$identifiers = array_filter( [ 'email'=>$contact['email'] ?? '', 'phone'=>$contact['phone'] ?? '' ] );
		if ( ! $identifiers ) return;
		if ( ! \DSA\Utilities\Atomic_Rate_Limiter::allow( 'form-subscriber|' . get_current_blog_id() . '|' . \DSA\Utilities\Origin_Checker::client_ip(), 5, 600, false ) ) return;
		global $wpdb; $locks = [];
		try {
			foreach ( $identifiers as $type=>$value ) {
				$key = 'kiwe-contact-' . substr( hash_hmac( 'sha256', get_current_blog_id() . '|' . $type . '|' . $value, wp_salt( 'nonce' ) ), 0, 40 );
				if ( (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,0)', $key ) ) !== '1' ) return;
				$locks[] = $key;
			}
			foreach ( $identifiers as $type=>$value ) if ( \pk_find_user( $value, $type ) || ( 'email' === $type && \pk_pending_wordpress_email_owner( $value ) ) ) return;
			// Use PhoneKey's existing native creation/factor owner, with the lowest public role for this capture.
			$role = static fn( $settings ) => array_replace( is_array( $settings ) ? $settings : [], [ 'signup_role'=>'subscriber' ] );
			add_filter( 'option_pk_settings_v3', $role ); add_filter( 'default_option_pk_settings_v3', $role );
			try { $type = array_key_first( $identifiers ); $id = \pk_create_user_for_identifier( $identifiers[$type], $type ); }
			finally { remove_filter( 'option_pk_settings_v3', $role ); remove_filter( 'default_option_pk_settings_v3', $role ); }
			if ( ! $id ) return;
			foreach ( $identifiers as $factor=>$value ) if ( $factor !== $type ) {
				update_user_meta( $id, 'pk_' . $factor . '_hash', \pk_hmac( $value ) );
				if ( 'phone' === $factor ) update_user_meta( $id, 'pk_phone_last4', substr( preg_replace( '/\D/', '', $value ), -4 ) );
				\pk_upsert_factor( $id, $factor, 'pending', \pk_hmac( $value ), [], $value );
			}
			$name = \DSA\Discussion\Public_Identity::clean( (string) ( $contact['name'] ?? '' ) );
			$fields = [ 'ID'=>$id ]; foreach ( [ 'first_name','last_name' ] as $key ) if ( ! empty( $contact[$key] ) ) $fields[$key] = $contact[$key];
			if ( $name ) $fields['display_name'] = $name;
			wp_update_user( $fields );
		} catch ( \Throwable $error ) { /* The original saved form must remain successful without disclosing account state. */ }
		finally { foreach ( array_reverse( $locks ) as $key ) $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $key ) ); }
	}

	/** Private settings adapter; the tested engine keeps validation, roles and encryption. */
	public static function admin_settings(): array { return function_exists( 'pk_settings' ) ? (array) \pk_settings() : []; }

	/** Use the site's existing Key signature with the fixed managed email endpoints. */
	public static function managed_email( ?array $message = null ): ?array {
		if ( ! function_exists( 'pk_website_setup_is_default' ) ) return null;
		$settings = self::admin_settings();
		$origin = untrailingslashit( home_url() );
		if ( ! str_starts_with( $origin, 'https://' ) || ! pk_website_setup_is_default( $settings ) ) return null;
		$body = wp_json_encode( array_replace( $message ?? [], [ 'origin'=>$origin ] ) );
		if ( ! is_string( $body ) || strlen( $body ) > ( isset( $message['attachment'] ) ? 800000 : 132000 ) ) return null;
		$headers = pk_gateway_signed_headers( $settings, $body );
		if ( ! $headers ) return null;
		$headers['Origin'] = $origin;
		$path = null === $message ? '/v1/email-status' : '/v1/email';
		$url = substr( pk_default_whatsapp_gateway_url(), 0, -strlen( '/v1/otp' ) ) . $path;
		$response = wp_safe_remote_post( $url, [
			'timeout'=>null === $message ? 5 : 12, 'redirection'=>0, 'limit_response_size'=>4096, 'headers'=>$headers, 'body'=>$body,
		] );
		if ( is_wp_error( $response ) || ! in_array( wp_remote_retrieve_response_code( $response ), [ 200, 202 ], true ) ) return null;
		$decoded = json_decode( wp_remote_retrieve_body( $response ), true );
		return is_array( $decoded ) && true === ( $decoded['ok'] ?? false ) ? $decoded : null;
	}

	public static function signup_roles(): array {
		$out = [];
		foreach ( (array) ( wp_roles()->roles ?? [] ) as $id=>$role ) if ( function_exists( 'pk_role_is_high_privilege_role' ) && ! \pk_role_is_high_privilege_role( $id ) ) $out[$id] = translate_user_role( $role['name'] );
		return $out;
	}
	public static function save_admin_settings( array $changes ) {
		if ( ! \DSA\Apps\Required_App_Service::allowed( 'auth' ) || ! function_exists( 'pk_save_settings_array' ) ) return new \WP_Error( 'kiwe_auth_forbidden', __( 'Authentication settings are unavailable.', 'dsa' ) );
		$fields = \DSA\Access\System_Control_Catalogue::fields( 'auth', \DSA\Apps\Required_App_Service::technical() );
		$allowed = array_fill_keys( array_map( static fn( $key ) => explode( '.', $key )[0], array_keys( $fields ) ), true );
		if ( array_diff_key( $changes, $allowed ) ) return new \WP_Error( 'kiwe_auth_forbidden', __( 'Choose an authentication setting available for your account.', 'dsa' ) );
		$original = get_option( 'pk_settings_v3', false ); $stored = is_array( $original ) ? $original : [];
		$current = self::admin_settings();
		$keys = array_fill_keys( array_keys( $changes ), true );
		// Let the existing native writer sanitize/encrypt, while persisting only changed keys.
		$anticipated = null;
		$filter = static function( $value, $old ) use ( $original, $stored, $keys, $changes, &$anticipated ) {
			if ( $old !== $original ) throw new \RuntimeException( 'Authentication settings changed. Refresh before saving.' );
			$next = array_replace( $stored, array_intersect_key( (array) $value, $keys ) );
			if ( isset( $changes['role_matrix'] ) ) {
				$next['role_matrix'] = (array) ( $stored['role_matrix'] ?? [] );
				foreach ( $changes['role_matrix'] as $role=>$fields ) $next['role_matrix'][$role] = array_replace( (array) ( $stored['role_matrix'][$role] ?? [] ), array_intersect_key( (array) ( $value['role_matrix'][$role] ?? [] ), $fields ) );
			}
			$anticipated = $next; return $next;
		};
		add_filter( 'pre_update_option_pk_settings_v3', $filter, 999, 2 );
		try { \pk_save_settings_array( array_replace_recursive( $current, $changes ) ); }
		finally { remove_filter( 'pre_update_option_pk_settings_v3', $filter, 999 ); }
		if ( null === $anticipated || get_option( 'pk_settings_v3', false ) !== $anticipated ) return new \WP_Error( 'kiwe_auth_write', __( 'Authentication settings could not be confirmed. Reload and review.', 'dsa' ) );
		return self::admin_settings();
	}
	/** Composer capability only; native PhoneKey retains all account, provider and assurance decisions. */
	public static function discussion_configuration(): array {
		$settings = function_exists( 'pk_settings' ) ? \pk_settings() : [];
		return [ 'available'=>function_exists( 'pk_rest_identify' ) && function_exists( 'pk_public_rest_allowed' ), 'identifierMode'=>(string) ( $settings['identifier_mode'] ?? '' ), 'phoneReady'=>function_exists( 'pk_phone_provider_ready' ) && \pk_phone_provider_ready() ];
	}
	public static function discussion_device_key(): string {
		$cookie = defined( 'PK_VISITOR_COOKIE' ) ? ( $_COOKIE[PK_VISITOR_COOKIE] ?? '' ) : '';
		if ( is_string( $cookie ) && preg_match( '/^[A-Za-z0-9_-]{24,128}$/D', $cookie ) ) return hash_hmac( 'sha256', $cookie, wp_salt( 'nonce' ) );
		if ( get_current_user_id() ) return hash_hmac( 'sha256', 'user:' . get_current_user_id() . '|session:' . wp_get_session_token(), wp_salt( 'nonce' ) );
		if ( ! function_exists( 'pk_visitor_hash' ) || ! defined( 'PK_VISITOR_COOKIE' ) ) return '';
		\pk_visitor_hash(); $cookie = $_COOKIE[PK_VISITOR_COOKIE] ?? '';
		// Never expose a pending receipt through the engine's IP/UA fallback.
		return is_string( $cookie ) && preg_match( '/^[A-Za-z0-9_-]{24,128}$/D', $cookie ) ? hash_hmac( 'sha256', $cookie, wp_salt( 'nonce' ) ) : '';
	}
	public static function discussion_own_contact(): array {
		$id = get_current_user_id(); $user = $id ? get_userdata( $id ) : null; if ( ! $user ) return [];
		$email = is_email( $user->user_email ) ? $user->user_email : '';
		$phone = function_exists( 'pk_user_phone' ) ? (string) \pk_user_phone( $id ) : '';
		$settings = function_exists( 'pk_settings' ) ? \pk_settings() : [];
		if ( $phone && ( ! $email || 'phone' === ( $settings['identifier_mode'] ?? '' ) ) ) return [ 'identifierType'=>'phone', 'identifier'=>$phone ];
		return $email ? [ 'identifierType'=>'email', 'identifier'=>$email ] : [];
	}
	public static function discussion_start_identity( \WP_REST_Request $request, array $input ) {
		$native = new \WP_REST_Request( 'POST' ); $native->set_headers( $request->get_headers() );
		if ( is_user_logged_in() ) {
			if ( self::account_verified( get_current_user_id() ) ) return [ 'ok'=>true, 'alreadyVerified'=>true ];
			if ( true !== \pk_account_rest_allowed( $native ) ) return new \WP_Error( 'kiwe_discussion_identity_forbidden', __( 'Refresh before verifying your account.', 'dsa' ), [ 'status'=>403 ] );
			$contact = self::discussion_own_contact(); if ( ! $contact ) return new \WP_Error( 'kiwe_discussion_identity_contact', __( 'Add a contact to your profile to verify it, or send for moderation.', 'dsa' ), [ 'status'=>409 ] );
			$native->set_param( 'factor', $contact['identifierType'] ); $native->set_param( 'identifier', $contact['identifier'] ); $native->set_param( 'deferOtpDelivery', true );
			return \pk_rest_account_factor_start( $native );
		}
		if ( true !== \pk_public_rest_allowed( $native ) ) return new \WP_Error( 'kiwe_discussion_identity_forbidden', __( 'Refresh before starting verification.', 'dsa' ), [ 'status'=>403 ] );
		foreach ( $input as $key=>$value ) $native->set_param( $key, $value ); $native->set_param( 'deferOtpDelivery', true );
		// Request-local presentation selects one OTP; it changes no saved policy, signup role or proof.
		$otp = static fn( $settings ) => array_replace( is_array( $settings ) ? $settings : [], [ 'email_delivery'=>'otp' ] );
		add_filter( 'option_pk_settings_v3', $otp ); add_filter( 'default_option_pk_settings_v3', $otp );
		try { return \pk_rest_identify( $native ); }
		finally { remove_filter( 'option_pk_settings_v3', $otp ); remove_filter( 'default_option_pk_settings_v3', $otp ); }
	}
	/** Format an already-public business contact; never reads account factors. */
	public static function normalize_public_phone( string $phone ): string {
		return function_exists( 'pk_normalize_phone' ) ? (string) pk_normalize_phone( $phone ) : (string) preg_replace( '/[^0-9+]/', '', $phone );
	}

	/** A billing address is not proof of a marketing destination. Never expose this in projections. */
	public static function campaign_contact( int $id, string $channel ): string {
		if ( $id < 1 || ! function_exists( 'pk_factor' ) || ! function_exists( 'pk_factor_verified' ) ) return '';
		$type = 'email' === $channel ? 'email' : ( in_array( $channel, [ 'sms','whatsapp' ], true ) ? 'phone' : '' );
		if ( ! $type || ! pk_factor_verified( $id, $type ) ) return '';
		$factor = pk_factor( $id, $type ); if ( ! is_array( $factor ) || 'verified' !== ( $factor['status'] ?? '' ) ) return '';
		if ( 'email' === $type ) {
			$user = get_userdata( $id ); $email = $user ? sanitize_email( $user->user_email ) : '';
			return $email && function_exists( 'pk_hmac' ) && hash_equals( (string) ( $factor['factor_hash'] ?? '' ), (string) pk_hmac( $email ) ) ? $email : '';
		}
		if ( ! function_exists( 'pk_decrypt' ) || ! function_exists( 'pk_normalize_phone' ) ) return '';
		$phone = (string) pk_normalize_phone( (string) pk_decrypt( (string) ( $factor['factor_value'] ?? '' ) ) );
		return preg_match( '/^\+[1-9][0-9]{7,14}$/', $phone ) ? $phone : '';
	}
	private $cart_payload;

	public function __construct( Cart_Payload_Service|\Closure $cart_payload ) {
		$this->cart_payload = $cart_payload;
	}

	public function is_available(): bool {
		return function_exists( 'pk_account_verified' ) || defined( 'PK_STAGE3_LOADED' );
	}

	public static function account_verified( int $user_id ): bool {
		return $user_id > 0 && ( function_exists( 'pk_account_verified' ) ? (bool) pk_account_verified( $user_id ) : (bool) get_user_meta( $user_id, 'pk_verified_at', true ) );
	}

	/** Read-only bounded projection, with the same latest-factor/legacy-proof semantics as PhoneKey. */
	public static function verified_accounts( array $user_ids ): array {
		$ids = array_values( array_unique( array_filter( array_map( 'absint', $user_ids ) ) ) );
		if ( count( $ids ) > 50 ) throw new \InvalidArgumentException( 'A bounded account projection is required.' );
		if ( ! $ids ) return [];
		update_meta_cache( 'user', $ids );
		$out = []; foreach ( $ids as $id ) $out[$id] = (bool) get_user_meta( $id, 'pk_verified_at', true );
		if ( ! function_exists( 'pk_t' ) ) return $out;
		global $wpdb;
		$table = \pk_t( 'factors' );
		$in = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
		$sql = "SELECT DISTINCT f.user_id FROM {$table} f INNER JOIN (SELECT MAX(id) AS id FROM {$table} WHERE user_id IN ({$in}) AND factor_type IN ('email','phone') GROUP BY user_id,factor_type) latest ON latest.id=f.id WHERE f.status='verified'";
		$verified = $wpdb->get_col( $wpdb->prepare( $sql, $ids ) );
		foreach ( (array) $verified as $id ) $out[(int) $id] = true;
		return $out;
	}

	/** Private account-management projection; PhoneKey remains the factor authority. */
	public static function security_completion( int $user_id ): ?array {
		return $user_id > 0 && function_exists( 'pk_security_completion' ) ? (array) pk_security_completion( $user_id ) : null;
	}
	public static function can_send_email_verification(): bool { return function_exists( 'pk_send_email_otp_or_link' ); }
	public static function email_verified( int $user_id ): bool { return $user_id > 0 && function_exists( 'pk_factor_verified' ) && (bool) pk_factor_verified( $user_id, 'email' ); }
	public static function send_email_verification( int $user_id, string $email ): array {
		return self::can_send_email_verification() ? (array) pk_send_email_otp_or_link( $user_id, $email, '', 'magic_link' ) : [];
	}

	/** Current admin's existing enrollment reminder only; no public projection or writes. */
	public static function admin_enrollment_steps(): array {
		$id = get_current_user_id();
		if ( ! is_admin() || wp_doing_ajax() || ! $id || ! function_exists( 'pk_admin_enrollment_complete' ) || ! pk_is_privileged( $id ) || pk_admin_enrollment_complete( $id ) ) return [];
		$steps = [];
		if ( ! get_user_meta( $id, 'pk_admin_password_bound_at', true ) ) $steps[] = __( 'Confirm your WordPress password.', 'dsa' );
		if ( pk_credential_count( $id ) < 1 ) $steps[] = __( 'Set up a passkey.', 'dsa' );
		if ( ! pk_admin_phone_bound( $id ) ) $steps[] = __( 'Bind a phone number.', 'dsa' );
		if ( ! pk_account_verified( $id ) ) $steps[] = __( 'Verify an email address or phone number.', 'dsa' );
		return $steps;
	}

	public static function admin_enrollment_url(): string {
		return function_exists( 'pk_surface_login_url' ) ? (string) pk_surface_login_url() : '';
	}

	public static function verified_factors( int $user_id ): array {
		return [
			'email' => $user_id > 0 && function_exists( 'pk_factor_verified' ) && pk_factor_verified( $user_id, 'email' ),
			'phone' => $user_id > 0 && function_exists( 'pk_factor_verified' ) && pk_factor_verified( $user_id, 'phone' ),
		];
	}

	public static function provider_ready(): bool {
		return function_exists( 'pk_phone_provider_ready' ) && pk_phone_provider_ready();
	}

	public function notification_ready(): bool {
		return function_exists( 'pk_whatsapp_notification_ready' ) && pk_whatsapp_notification_ready();
	}

	public function send_notification( string $phone, string $message, string $purpose, array $context = [] ) {
		if ( ! $this->notification_ready() || ! function_exists( 'pk_send_whatsapp_message' ) ) {
			return new \WP_Error( 'phonekey_whatsapp_unavailable', __( 'Key.kiwe WhatsApp is not configured.', 'dsa' ) );
		}

		return pk_send_whatsapp_message( $phone, $message, $purpose, $context );
	}

	public function report_fallback( string $phone, string $request_id, bool $accepted ): void {
		if ( function_exists( 'pk_report_whatsapp_fallback_event' ) ) {
			pk_report_whatsapp_fallback_event( $phone, $request_id, $accepted );
		}
	}

	public function public_data( bool $runtime_only = false ): array {
		return [
			'available' => $this->is_available(),
			'restUrl'   => defined( 'PK_NS' ) ? esc_url_raw( get_rest_url( null, PK_NS . '/' ) ) : '',
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'config'    => $this->config_data(),
			'user'      => $this->user_data(),
			'cart'      => $this->cart_data( $runtime_only ),
			'account'   => $this->account_links(),
			'loginUrl'  => wp_login_url( home_url( $this->request_uri() ) ),
			'logoutUrl' => wp_logout_url( home_url( '/' ) ),
			'resetPasswordUrl' => wp_lostpassword_url(),
		];
	}

	public function boot_data(): array {
		$has_commerce = \DSA\Apps\Store_App_Service::enabled();

		return [
			'available' => $this->is_available(),
			'restUrl'   => defined( 'PK_NS' ) ? esc_url_raw( get_rest_url( null, PK_NS . '/' ) ) : '',
			'nonce'     => '',
			'config'    => $this->config_data(),
			'user'      => [
				'loggedIn'        => false,
				'badgeCount'      => 0,
				'completionItems' => [],
			],
			'cart'      => [
				'available'       => $has_commerce,
				'count'           => 0,
				'itemCount'       => 0,
				'total'           => '',
				'cartUrl'         => $has_commerce && function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
				'checkoutUrl'     => $has_commerce && function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
				'items'           => [],
				'recommendations' => [],
				'upsells'         => [],
			],
			'account'   => [],
			'loginUrl'  => wp_login_url( home_url( '/' ) ),
			'logoutUrl' => '',
			'resetPasswordUrl' => wp_lostpassword_url(),
		];
	}

	private function config_data(): array {
		if ( ! function_exists( 'pk_settings' ) ) {
			return [
				'identifierMode' => 'email_or_phone',
				'appIdentifierMode' => 'email_or_phone',
				'phoneReady'     => false,
				'purchaseGateEnabled' => false,
			];
		}

		$settings = pk_settings();

		return [
			'identifierMode' => sanitize_key( $settings['identifier_mode'] ?? 'email_or_phone' ),
			'appIdentifierMode' => sanitize_key( $settings['app_identifier_mode'] ?? ( $settings['identifier_mode'] ?? 'email_or_phone' ) ),
			'phoneReady'     => function_exists( 'pk_phone_provider_ready' ) ? (bool) pk_phone_provider_ready() : false,
			'purchaseGateEnabled' => (bool) apply_filters( 'dsa_purchase_identity_gate_enabled', false ),
		];
	}

	private function user_data(): array {
		$purchase_gate = $this->purchase_gate_state();
		if ( ! is_user_logged_in() ) {
			return [
				'loggedIn'         => false,
				'badgeCount'       => 1,
				'completionItems'  => [ __( 'Sign in to save your profile.', 'dsa' ) ],
				'purchaseAllowed'  => ! empty( $purchase_gate['allowed'] ),
				'purchaseGateState'=> sanitize_key( (string) ( $purchase_gate['state'] ?? 'signup_required' ) ),
				'purchaseGateMessage' => sanitize_text_field( (string) ( $purchase_gate['message'] ?? '' ) ),
			];
		}

		$user_id = get_current_user_id();
		$user    = get_userdata( $user_id );
		$first   = get_user_meta( $user_id, 'first_name', true );
		$last    = get_user_meta( $user_id, 'last_name', true );
		$avatar  = $this->avatar_url( $user_id );
		$phone   = function_exists( 'pk_user_phone' ) ? (string) pk_user_phone( $user_id ) : '';
		$identity_verified = self::account_verified( $user_id );
		$security = function_exists( 'pk_security_completion' )
			? (array) pk_security_completion( $user_id )
			: [
				'state' => $identity_verified ? 'verified' : 'unverified',
				'complete' => $identity_verified,
				'identityVerified' => $identity_verified,
				'emailVerified' => $identity_verified,
				'phoneVerified' => false,
				'passkeyEnrolled' => false,
			];
		$verified = ! empty( $security['complete'] );
		$guest_application = \DSA\Access\Guest_Contribution_Service::profile_state( $user_id );

		$completion = [];

		if ( ! $first ) {
			$completion[] = __( 'Add first name', 'dsa' );
		}

		if ( ! $last ) {
			$completion[] = __( 'Add last name', 'dsa' );
		}

		if ( ! $identity_verified ) {
			$completion[] = __( 'Verify account', 'dsa' );
		}
		if ( $identity_verified && empty( $security['emailVerified'] ) ) {
			$completion[] = __( 'Verify recovery email', 'dsa' );
		}
		if ( $identity_verified && empty( $security['phoneVerified'] ) ) {
			$completion[] = __( 'Verify phone number', 'dsa' );
		}
		if ( $identity_verified && empty( $security['passkeyEnrolled'] ) ) {
			$completion[] = __( 'Set up passkey', 'dsa' );
		}

		$is_privileged = function_exists( 'pk_is_privileged' ) && pk_is_privileged( $user_id );
		$privileged_enrollment_complete = ! $is_privileged || ( function_exists( 'pk_admin_enrollment_complete' ) && pk_admin_enrollment_complete( $user_id ) );

		return [
			'loggedIn'        => true,
			'workspaceUrl'    => class_exists( \DSA\Access\Workspace_Admin_Service::class ) ? \DSA\Access\Workspace_Admin_Service::app_launch_url( $user ) : '',
			'isAdmin'         => current_user_can( 'manage_options' ),
			'isPrivileged'    => $is_privileged,
			'privilegedEnrollmentComplete' => $privileged_enrollment_complete,
			'privilegedEnrollmentRequired' => $is_privileged && ! $privileged_enrollment_complete,
			'canManageOrders'  => \DSA\Apps\Store_App_Service::enabled() && ( current_user_can( 'manage_woocommerce' ) || current_user_can( 'manage_options' ) ),
			'canModerate'      => current_user_can( 'moderate_comments' ) || current_user_can( 'manage_options' ),
			'canUseNotifications' => current_user_can( 'read' ) && current_user_can( 'kiwe_use_notifications' ),
			'inboxUnreadCount' => \DSA\Notifications\Admin_Event_Notification_Service::unread_count(),
			'id'              => $user_id,
			'displayName'     => $user ? $user->display_name : '',
			'userLogin'       => $user ? $user->user_login : '',
			'publicProfileEditable' => \DSA\Onboarding\User_Profile_Service::eligible( $user_id ),
			'publicProfile' => \DSA\Onboarding\User_Profile_Service::eligible( $user_id ) ? \DSA\Onboarding\User_Profile_Service::public_fields( $user_id ) : [],
			'firstName'       => (string) $first,
			'lastName'        => (string) $last,
			'email'           => $user ? $user->user_email : '',
			'phone'           => $phone,
			'avatar'          => $avatar,
			'verified'        => $verified,
			'identityVerified'=> $identity_verified,
			'verificationState'=> sanitize_key( $security['state'] ?? ( $verified ? 'verified' : 'unverified' ) ),
			'emailVerified'   => ! empty( $security['emailVerified'] ),
			'phoneVerified'   => ! empty( $security['phoneVerified'] ),
			'passkeyEnrolled' => ! empty( $security['passkeyEnrolled'] ),
			'guestApplication'=> $guest_application,
			'purchaseAllowed' => ! empty( $purchase_gate['allowed'] ),
			'purchaseGateState'=> sanitize_key( (string) ( $purchase_gate['state'] ?? 'allowed' ) ),
			'purchaseGateMessage' => sanitize_text_field( (string) ( $purchase_gate['message'] ?? '' ) ),
			'badgeCount'      => count( $completion ),
			'completionItems' => $completion,
			'editProfileUrl'  => \DSA\Apps\Store_App_Service::enabled() && function_exists( 'wc_get_endpoint_url' ) && function_exists( 'wc_get_page_permalink' )
				? wc_get_endpoint_url( 'edit-account', '', wc_get_page_permalink( 'myaccount' ) )
				: admin_url( 'profile.php' ),
			'verifyUrl'       => \DSA\Apps\Store_App_Service::enabled() && function_exists( 'wc_get_page_permalink' )
				? wc_get_page_permalink( 'myaccount' )
				: admin_url( 'profile.php' ),
		];
	}

	private function purchase_gate_state(): array {
		$state = apply_filters( 'dsa_purchase_identity_gate_state', [] );
		return is_array( $state ) ? $state : [];
	}

	private function avatar_url( int $user_id ): string {
		$attachment_id = (int) get_user_meta( $user_id, 'kiwe_avatar_id', true );

		if ( $attachment_id ) {
			$url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );

			if ( $url ) {
				return $url;
			}
		}

		return get_avatar_url( $user_id, [ 'size' => 128 ] );
	}

	private function cart_data( bool $runtime_only = false ): array {
		if ( ! \DSA\Apps\Store_App_Service::enabled() ) return \DSA\Apps\Store_App_Service::inactive_cart( $runtime_only );
		if ( $this->cart_payload instanceof \Closure ) $this->cart_payload = ( $this->cart_payload )();
		return $runtime_only ? $this->cart_payload->runtime_data() : $this->cart_payload->cart_data();
	}

	private function account_links(): array {
		if ( ! \DSA\Apps\Store_App_Service::enabled() || ! function_exists( 'wc_get_account_menu_items' ) || ! function_exists( 'wc_get_account_endpoint_url' ) ) {
			return [];
		}

		$links = [];

		foreach ( wc_get_account_menu_items() as $endpoint => $label ) {
			if ( in_array( $endpoint, [ 'dashboard', 'edit-account', 'customer-logout' ], true ) ) {
				continue;
			}

			$links[] = [
				'id'    => sanitize_key( $endpoint ),
				'label' => wp_strip_all_tags( $label ),
				'url'   => wc_get_account_endpoint_url( $endpoint ),
			];
		}

		return $links;
	}

	private function request_uri(): string {
		$uri = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) );
		return '/' . ltrim( $uri, '/' );
	}
}
