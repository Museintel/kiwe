<?php
namespace DSA\Access;

use DSA\Onboarding\Design_Context_Profile_Service as Profile;
use DSA\Utilities\Origin_Checker;

if ( ! defined( 'ABSPATH' ) ) exit;

/** Team membership begins when the recipient sets a password through WordPress. */
final class Team_Invitation_Service {
	public const ACTION = 'kiwe_invite_teammate';
	public const ROLE = 'kiwe_team_member';
	public const PENDING_ROLE = 'kiwe_team_pending';
	public const PROFILE_CAP = 'kiwe_team_profile';
	private const INVITATION_TTL = 7 * 24 * 60 * 60;
	private const COOLDOWN = 60;
	private static ?array $role_change = null;

	public function register(): void {
		add_action( 'admin_post_' . self::ACTION, [ $this, 'screen' ] );
		add_action( 'after_password_reset', [ $this, 'accept' ], 10, 1 );
	}

	public static function url(): string {
		return add_query_arg( 'action', self::ACTION, admin_url( 'admin-post.php' ) );
	}

	public static function allowed( int $actor ): bool {
		if ( ! $actor || Team_Workspace_Service::suspended( $actor ) ) return false;
		foreach ( [ 'kiwe_manage_team', 'create_users', 'edit_users', 'list_users', 'promote_users' ] as $cap ) {
			if ( ! user_can( $actor, $cap ) ) return false;
		}
		return true;
	}

	private static function pending_key(): string {
		return '_kiwe_team_invitation_' . get_current_blog_id();
	}

	private static function digest( string $email ): string {
		return hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) );
	}

	/** Permit only the role and recipient of the active native invitation step. */
	public static function permits_role_change( int $id, string $key, array $caps ): bool {
		global $wpdb;
		$change = self::$role_change;
		if ( ! $change || $change['blog'] !== get_current_blog_id()
			|| $key !== $wpdb->get_blog_prefix( $change['blog'] ) . 'capabilities'
			|| $caps !== [ $change['role']=>true ] || ( $change['id'] && $change['id'] !== $id ) ) return false;
		$user = get_userdata( $id );
		return $user && hash_equals( $change['digest'], self::digest( $user->user_email ) );
	}

	private static function with_role( string $role, string $digest, int $id, callable $work ) {
		$previous = self::$role_change;
		self::$role_change = [ 'blog'=>get_current_blog_id(), 'role'=>$role, 'digest'=>$digest, 'id'=>$id ];
		try { return $work(); } finally { self::$role_change = $previous; }
	}

	private static function exact_role( string $role, array $caps ): bool {
		$definition = get_role( $role );
		return $definition && count( $definition->capabilities ) === count( $caps )
			&& array_intersect_assoc( $definition->capabilities, $caps ) == $caps;
	}

	private static function prepare_roles(): bool {
		if ( ! get_role( self::PENDING_ROLE ) ) add_role( self::PENDING_ROLE, __( 'Invited teammate', 'dsa' ), [ 'read'=>true ] );
		if ( ! get_role( self::ROLE ) ) add_role( self::ROLE, __( 'Team member', 'dsa' ), [ 'read'=>true, self::PROFILE_CAP=>true ] );
		return self::exact_role( self::PENDING_ROLE, [ 'read'=>true ] )
			&& self::exact_role( self::ROLE, [ 'read'=>true, self::PROFILE_CAP=>true ] );
	}

	/** The site owner uses the private form, which keeps the email in WordPress. */
	public function invite( array $input ) {
		$actor = get_current_user_id();
		if ( ! self::allowed( $actor ) ) return new \WP_Error( 'kiwe_team_invite_role', 'You need permission to invite teammates.' );
		$email = sanitize_email( (string) ( $input['email'] ?? '' ) );
		$first = sanitize_text_field( (string) ( $input['firstName'] ?? '' ) );
		$last = sanitize_text_field( (string) ( $input['lastName'] ?? '' ) );
		$job = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		$public = 'yes' === ( $input['public'] ?? '' );
		$name = trim( $first . ' ' . $last );
		if ( ! is_email( $email ) || strlen( $email ) > 254 || ( $public && ( '' === $name || is_email( $name ) || str_contains( $name, '@' ) ) )
			|| preg_match_all( '/./us', $first ) > 100 || preg_match_all( '/./us', $last ) > 100 || preg_match_all( '/./us', $job ) > 200 ) {
			return new \WP_Error( 'kiwe_team_invite_details', 'Enter a valid email and a public name if the teammate should appear on the website.' );
		}
		global $wpdb;
		$digest = self::digest( $email );
		$lock = 'kiwe-team-invite-' . substr( hash( 'sha256', $wpdb->users . $digest ), 0, 36 );
		if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,0)', $lock ) ) ) {
			return new \WP_Error( 'kiwe_team_invite_busy', 'An invitation for this address is finishing. Check again shortly.' );
		}
		try {
			$existing = email_exists( $email );
			$pending = $existing ? get_user_meta( $existing, self::pending_key(), true ) : null;
			$user = $existing ? get_userdata( $existing ) : null;
			if ( $existing && ( ! is_array( $pending ) || ! $user || ( $pending['digest'] ?? '' ) !== $digest || ! current_user_can( 'edit_user', $existing )
				|| $user->caps !== [ self::PENDING_ROLE=>true ] ) ) {
				return new \WP_Error( 'kiwe_team_invite_existing', 'An account already uses this email. Review the existing account in Users.' );
			}
			if ( ! self::prepare_roles() ) return new \WP_Error( 'kiwe_team_invite_policy', 'Review the Team member access settings before inviting someone.' );
			if ( $pending && time() - (int) ( $pending['sentAt'] ?? 0 ) < self::COOLDOWN ) {
				return new \WP_Error( 'kiwe_team_invite_recent', 'A link was requested for this teammate moments ago.' );
			}
			if ( ! $user ) {
				$account = self::with_role( self::PENDING_ROLE, $digest, 0, static fn() => ( new Team_Workspace_Service() )->create_account( [
					'email'=>$email, 'firstName'=>$first, 'lastName'=>$last, 'role'=>self::PENDING_ROLE,
				], true ) );
				if ( is_wp_error( $account ) ) return $account;
				$user = get_user_by( 'login', $account['login'] );
			}
			if ( ! $user || $user->caps !== [ self::PENDING_ROLE=>true ] || ( $public && $user->display_name !== $name ) ) {
				return new \WP_Error( 'kiwe_team_invite_profile', 'Review the pending account and its public display name in Users.' );
			}
			$approval = [ 'digest'=>$digest, 'actor'=>$actor, 'sentAt'=>time(), 'expiry'=>time() + self::INVITATION_TTL,
				'public'=>$public, 'name'=>$name, 'title'=>$job ];
			if ( ! update_user_meta( $user->ID, self::pending_key(), wp_slash( $approval ) ) ) {
				return new \WP_Error( 'kiwe_team_invite_pending', 'The invitation could not be recorded. Review the pending account before trying again.' );
			}
			// WordPress owns the single-use password setup link and the site's configured mail delivery.
			$delivery = retrieve_password( $user->user_login );
			if ( true !== $delivery ) {
				return new \WP_Error( 'kiwe_team_invite_mail', 'The account is pending. Check the site’s Email settings and send the invitation again.' );
			}
			return [ 'status'=>'awaiting_acceptance' ];
		} finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}

	public function accept( \WP_User $user ): void {
		$invitation = get_user_meta( $user->ID, self::pending_key(), true );
		if ( ! is_array( $invitation ) || $user->caps !== [ self::PENDING_ROLE=>true ]
			|| (int) ( $invitation['expiry'] ?? 0 ) <= time() || ! hash_equals( (string) ( $invitation['digest'] ?? '' ), self::digest( $user->user_email ) )
			|| ! self::allowed( (int) ( $invitation['actor'] ?? 0 ) ) || ! user_can( (int) $invitation['actor'], 'edit_user', $user->ID )
			|| Team_Workspace_Service::suspended( $user->ID )
			|| ( is_multisite() && ! is_user_member_of_blog( $user->ID ) )
			|| ! self::exact_role( self::ROLE, [ 'read'=>true, self::PROFILE_CAP=>true ] ) ) return;
		self::with_role( self::ROLE, $invitation['digest'], $user->ID, fn() => $user->set_role( self::ROLE ) );
		clean_user_cache( $user->ID );
		$confirmed = get_userdata( $user->ID );
		if ( ! $confirmed || $confirmed->caps !== [ self::ROLE=>true ] ) return;
		if ( true === ( $invitation['public'] ?? false ) && ! empty( $invitation['name'] ) && $invitation['name'] === $user->display_name ) {
			update_user_meta( $user->ID, Profile::USER_META_TEAM_TITLE, wp_slash( $invitation['title'] ) );
			update_user_meta( $user->ID, Profile::USER_META_TEAM_MEMBER, '1' );
		}
		delete_user_meta( $user->ID, self::pending_key(), $invitation );
	}

	public function screen(): void {
		if ( ! self::allowed( get_current_user_id() ) ) wp_die( esc_html__( 'Team invitation access is required.', 'dsa' ), '', [ 'response'=>403 ] );
		$result = null;
		if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			if ( ! Origin_Checker::is_same_site_request() ) wp_die( esc_html__( 'Open the invitation form on this website.', 'dsa' ), '', [ 'response'=>403 ] );
			check_admin_referer( self::ACTION );
			$input = [];
			foreach ( [ 'email', 'firstName', 'lastName', 'title', 'public' ] as $key ) {
				$input[ $key ] = is_string( $_POST[ $key ] ?? null ) ? wp_unslash( $_POST[ $key ] ) : '';
			}
			$result = $this->invite( $input );
		}
		nocache_headers();
		header( 'Referrer-Policy: no-referrer' );
		echo '<!doctype html><html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
		echo '<title>' . esc_html__( 'Invite a teammate', 'dsa' ) . '</title><main>';
		echo '<h1>' . esc_html__( 'Invite a teammate', 'dsa' ) . '</h1>';
		if ( is_wp_error( $result ) ) echo '<p role="alert">' . esc_html( $result->get_error_message() ) . '</p>';
		elseif ( $result ) echo '<p role="status">' . esc_html__( 'WordPress accepted the email for delivery. The account becomes a Team member after they use that link to set a password.', 'dsa' ) . '</p>';
		echo '<p>' . esc_html__( 'Team members can sign in and manage their own profile. Choose separately whether this person appears on the website.', 'dsa' ) . '</p>';
		echo '<form method="post" action="' . esc_url( self::url() ) . '">';
		wp_nonce_field( self::ACTION );
		foreach ( [ 'email'=>[ 'email', __( 'Invitation email', 'dsa' ), 254 ], 'firstName'=>[ 'text', __( 'First name', 'dsa' ), 100 ],
			'lastName'=>[ 'text', __( 'Last name', 'dsa' ), 100 ], 'title'=>[ 'text', __( 'Public job title', 'dsa' ), 200 ] ] as $key => [ $type, $label, $max ] ) {
			echo '<p><label>' . esc_html( $label ) . '<br><input name="' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" maxlength="' . (int) $max . '"' . ( 'email' === $key ? ' required' : '' ) . '></label></p>';
		}
		echo '<p><label><input type="checkbox" name="public" value="yes"> ' . esc_html__( 'Show their name and job title on the website after they join', 'dsa' ) . '</label></p>';
		echo '<p><button>' . esc_html__( 'Send invitation', 'dsa' ) . '</button></p></form>';
		echo '<p><a href="' . esc_url( Team_Workspace_Service::url() ) . '">' . esc_html__( 'Back to Teams', 'dsa' ) . '</a></p></main></html>';
		exit;
	}
}
