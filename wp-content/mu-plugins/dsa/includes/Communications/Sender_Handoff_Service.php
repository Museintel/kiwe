<?php

namespace DSA\Communications;

use DSA\Security\Secret_Store;
use DSA\Settings;
use DSA\Site\Site_Identity_Service;

if ( ! defined( 'ABSPATH' ) ) exit;

/** A managed site keeps its current mail transport until the new mailbox proves delivery. */
final class Sender_Handoff_Service {
	private const PENDING = 'dsa_pending_email_sender';

	public static function required( array $email ): bool {
		return 'managed' === ( $email['transport'] ?? '' ) || ! empty( $email['verified_handoff'] );
	}

	private static function fingerprint( array $email ): string {
		return hash_hmac( 'sha256', serialize( $email ), wp_salt( 'auth' ) );
	}

	private static function matches_contact( string $from ): bool {
		return is_email( $from ) && strtolower( Site_Identity_Service::store_email() ) === strtolower( $from );
	}

	public static function status(): array {
		$email = ( new Settings() )->all()['email'];
		$pending = self::pending();
		return [
			'transport' => $email['transport'],
			'activeEmail' => $email['from_email'],
			'publicEmail' => Site_Identity_Service::store_email(),
			'pendingEmail' => $pending['email']['from_email'] ?? '',
			'verifyInWordPress' => admin_url( 'admin.php?page=kiwe-email' ),
		];
	}

	public static function pending(): array {
		if ( ! Email_Service::can_manage() ) return [];
		$pending = get_transient( self::PENDING );
		return is_array( $pending ) && ! empty( $pending['code'] ) && (int) get_current_user_id() === $pending['user'] ? $pending : [];
	}

	public static function start( array $next, array $current ): string {
		if ( ! Email_Service::can_manage() ) return 'unavailable';
		$smtp = $next['smtp'];
		$host = (string) $smtp['host'];
		$secure_port = ( 'ssl' === $smtp['encryption'] && 465 === $smtp['port'] ) || ( 'tls' === $smtp['encryption'] && 587 === $smtp['port'] );
		if ( empty( $next['enabled'] ) || ! self::matches_contact( $next['from_email'] )
			|| ! $secure_port || ! $smtp['auth'] || '' === $smtp['username'] || ! filter_var( $host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME )
			|| ! str_contains( $host, '.' ) || ! wp_http_validate_url( 'https://' . $host )
			|| '' === Secret_Store::decrypt( $smtp['password'] ) ) {
			return 'invalid-sender';
		}
		$pending = get_transient( self::PENDING );
		if ( is_array( $pending ) && $pending['requested'] + MINUTE_IN_SECONDS > time() ) return 'wait';

		$code = bin2hex( random_bytes( 8 ) );
		$next['verified_handoff'] = true;
		$pending = [
			'user'      => get_current_user_id(),
			'requested' => time(),
			'expected'  => self::fingerprint( $current ),
			'code'      => self::fingerprint( [ $code ] ),
			'email'     => $next,
		];
		if ( ! set_transient( self::PENDING, $pending, 20 * MINUTE_IN_SECONDS ) ) return 'unavailable';
		if ( self::send( $next, $code ) ) return 'sent';

		// The short cooldown still applies when a provider rejects the message.
		$pending['code'] = '';
		set_transient( self::PENDING, $pending, MINUTE_IN_SECONDS );
		return 'send-failed';
	}

	public static function confirm( Settings $settings, string $code ): string {
		$pending = self::pending();
		if ( ! $pending || ! self::matches_contact( $pending['email']['from_email'] ) ) return 'expired';
		if ( ! preg_match( '/^[0-9a-f]{16}$/D', $code ) || ! hash_equals( $pending['code'], self::fingerprint( [ $code ] ) ) ) return 'invalid-code';
		$raw = get_option( DSA_OPTION_SETTINGS, null );
		if ( ! is_array( $raw ) || ! hash_equals( $pending['expected'], self::fingerprint( $settings->all()['email'] ) )
			|| ! $settings->compare_and_update_selected( $raw, [ 'email' => $pending['email'] ] ) ) return 'changed';

		delete_transient( self::PENDING );
		// Clear the process-local option entry as well as the transient's persisted row.
		wp_cache_delete( '_transient_' . self::PENDING, 'options' );
		$cached = wp_cache_get( 'alloptions', 'options' );
		if ( isset( $cached[ '_transient_' . self::PENDING ] ) ) wp_cache_delete( 'alloptions', 'options' );
		update_option( 'dsa_email_last_test', [
			'recipient_hash' => hash_hmac( 'sha256', strtolower( $pending['email']['from_email'] ), wp_salt( 'auth' ) ),
			'success' => true,
			'message' => __( 'Sender verification code received and confirmed.', 'dsa' ),
			'time' => current_time( 'mysql' ),
		], false );
		delete_option( 'dsa_email_last_failure' );
		return 'verified';
	}

	public static function apply_smtp_settings( $phpmailer, array $smtp ): void {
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

	private static function send( array $email, string $code ): bool {
		try {
			require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
			require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
			require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
			$mailer = new \PHPMailer\PHPMailer\PHPMailer( true );
			self::apply_smtp_settings( $mailer, $email['smtp'] );
			$mailer->Timeout = 8;
			$mailer->CharSet = 'UTF-8';
			$mailer->setFrom( $email['from_email'], $email['from_name'] );
			$mailer->addAddress( $email['from_email'] );
			$mailer->Subject = __( 'Verify your Kiwe website sender', 'dsa' );
			$mailer->Body = sprintf(
				__( "Enter this code in Kiwe Apps → Email to activate this sender for %1\$s: %2\$s\n\nThe code is valid for 20 minutes.", 'dsa' ),
				home_url(), $code
			);
			return $mailer->send();
		} catch ( \Exception $error ) {
			return false;
		}
	}
}
