<?php

namespace DSA\Communications;

use DSA\Security\Secret_Store;
use DSA\Settings;
use DSA\Site\Site_Identity_Service;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Email_Service {
	private $settings;
	private bool $registered = false;

	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	public function register(): void {
		if ( $this->registered ) {
			return;
		}

		$this->registered = true;
		// A site may have a host-mail or legacy SMTP plugin that also configures
		// PHPMailer. When Kiwe SMTP is selected it is the explicit administrator
		// choice, so apply it last without replacing WordPress' mail pipeline.
		add_action( 'phpmailer_init', [ $this, 'configure_phpmailer' ], PHP_INT_MAX );
		add_filter( 'wp_mail_from', [ $this, 'filter_from_email' ] );
		add_filter( 'wp_mail_from_name', [ $this, 'filter_from_name' ] );
		add_filter( 'pre_wp_mail', [ $this, 'send_managed' ], PHP_INT_MAX, 2 );
		add_action( 'wp_mail_failed', [ $this, 'record_failure' ] );
		add_filter( 'woocommerce_email_reply_to_enabled', [ $this, 'woo_customer_reply_enabled' ], 20, 2 );
		add_filter( 'woocommerce_email_reply_to_address', [ $this, 'woo_customer_reply_address' ], 20, 2 );
	}

	public function woo_customer_reply_enabled( bool $enabled, $email ): bool {
		return $enabled || '' !== $this->woo_customer_reply_address( '', $email );
	}

	public function woo_customer_reply_address( string $address, $email ): string {
		if ( ! $email instanceof \WC_Email || ! $email->is_customer_email() ) return $address;
		$contact = Site_Identity_Service::store_email();
		return is_email( $contact ) ? $contact : $address;
	}

	public static function can_manage(): bool {
		return current_user_can( 'manage_options' ) || ( current_user_can( 'kiwe_manage_notification_policy' ) && current_user_can( 'kiwe_manage_team' ) );
	}

	public function send_managed( $answer, array $mail ) {
		if ( null !== $answer ) return $answer;
		$config = $this->config();
		if ( empty( $config['enabled'] ) || 'managed' !== $config['transport'] ) return null;
		$message = Managed_Email_Transport::message( $mail, ! empty( $config['managed_campaigns'] ), ! empty( $config['managed_replies'] ) );
		if ( null === $message ) return null;
		if ( Managed_Email_Transport::send( $message ) ) return true;
		$this->record_failure( new \WP_Error( 'kiwe_managed_email_unavailable', __( 'The Kiwe managed sender could not accept this email.', 'dsa' ) ) );
		return false;
	}

	public function send( string $to, string $subject, string $message, array $headers = [] ) {
		// Keep explicit sends deterministic even if this service was constructed
		// before email delivery was enabled during the current request.
		$this->register();
		$config = $this->config();

		if ( empty( $config['enabled'] ) ) {
			return new \WP_Error( 'dsa_email_disabled', __( 'Kiwe Email is disabled.', 'dsa' ) );
		}

		$to = sanitize_email( $to );

		if ( ! is_email( $to ) ) {
			return new \WP_Error( 'dsa_email_invalid_recipient', __( 'The reminder email address is invalid.', 'dsa' ) );
		}

		$sent = wp_mail( $to, wp_strip_all_tags( $subject ), $message, $headers );

		if ( ! $sent ) {
			return new \WP_Error( 'dsa_email_send_failed', __( 'WordPress could not hand the message to the configured mail transport.', 'dsa' ) );
		}

		return true;
	}

	public function configure_phpmailer( $phpmailer ): void {
		$config = $this->config();
		$smtp = isset( $config['smtp'] ) && is_array( $config['smtp'] ) ? $config['smtp'] : [];

		if ( empty( $config['enabled'] ) || 'smtp' !== ( $config['transport'] ?? 'wordpress' ) || empty( $smtp['host'] ) ) {
			return;
		}

		$phpmailer->isSMTP();
		$phpmailer->Host = sanitize_text_field( (string) $smtp['host'] );
		$phpmailer->Port = max( 1, min( 65535, absint( $smtp['port'] ?? 587 ) ) );
		$phpmailer->SMTPAuth = ! empty( $smtp['auth'] );
		$encryption = sanitize_key( (string) ( $smtp['encryption'] ?? 'tls' ) );
		$phpmailer->SMTPSecure = in_array( $encryption, [ 'tls', 'ssl' ], true ) ? $encryption : '';

		if ( $phpmailer->SMTPAuth ) {
			$phpmailer->Username = sanitize_text_field( (string) ( $smtp['username'] ?? '' ) );
			$phpmailer->Password = Secret_Store::decrypt( (string) ( $smtp['password'] ?? '' ) );
		}
	}

	public function filter_from_email( string $email ): string {
		$config = $this->config();
		if ( 'managed' === ( $config['transport'] ?? '' ) ) return $email;
		$configured = sanitize_email( (string) ( $config['from_email'] ?? '' ) );
		return is_email( $configured ) ? $configured : $email;
	}

	public function filter_from_name( string $name ): string {
		$config = $this->config();
		if ( 'managed' === ( $config['transport'] ?? '' ) ) return $name;
		$configured = sanitize_text_field( (string) ( $config['from_name'] ?? '' ) );
		return '' !== $configured ? $configured : $name;
	}

	public function record_failure( $error ): void {
		$message = is_wp_error( $error ) ? $error->get_error_message() : __( 'Unknown mail transport error.', 'dsa' );
		update_option(
			'dsa_email_last_failure',
			[
				'message' => sanitize_text_field( $message ),
				'time'    => current_time( 'mysql' ),
			],
			false
		);
	}

	public function diagnostics(): array {
		$config = $this->config();
		$smtp = is_array( $config['smtp'] ?? null ) ? $config['smtp'] : [];
		$last_test = get_option( 'dsa_email_last_test', [] );
		$smtp_ready = ! empty( $smtp['host'] ) && ( empty( $smtp['auth'] ) || ( ! empty( $smtp['username'] ) && ! empty( $smtp['password'] ) ) );
		$transport_ready = 'smtp' !== ( $config['transport'] ?? 'wordpress' ) || $smtp_ready;

		return [
			'enabled'      => ! empty( $config['enabled'] ),
			'transport'    => $config['transport'],
			'from_email'   => sanitize_email( (string) ( $config['from_email'] ?? '' ) ),
			'smtp_ready'   => $smtp_ready,
			'fallback_ready' => ! empty( $config['enabled'] ) && $transport_ready && ! empty( $last_test['success'] ),
			'last_test'    => $last_test,
			'last_failure' => get_option( 'dsa_email_last_failure', [] ),
		];
	}

	private function config(): array {
		$all = $this->settings->all();
		$defaults = $this->settings->defaults();
		return wp_parse_args( $all['email'] ?? [], $defaults['email'] ?? [] );
	}
}
