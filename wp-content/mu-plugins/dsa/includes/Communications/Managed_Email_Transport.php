<?php

namespace DSA\Communications;

use DSA\Settings;
use DSA\PhoneKey\PhoneKey_Bridge;

if ( ! defined( 'ABSPATH' ) ) exit;

/** Uses the enrolled website's Key credential. Mailbox access stays on Key. */
final class Managed_Email_Transport {
	public static function status(): array {
		$status = PhoneKey_Bridge::managed_email();
		$from = $status['fromEmail'] ?? '';
		if ( ! is_string( $from ) || ! is_email( $from ) || ! str_ends_with( strtolower( $from ), '@kiwelaunch.com' ) ) return [];
		return [
			'from_email' => strtolower( $from ),
			'managed_campaigns' => true === ( $status['campaigns'] ?? false ),
			'managed_replies' => true === ( $status['replyTo'] ?? false ),
		];
	}

	public static function enroll_default(): void {
		$settings = new Settings();
		$email = $settings->all()['email'];
		// A site owner's explicit choice and any existing configured transport have priority.
		if ( ! empty( $email['sender_choice'] ) || 'wordpress' !== $email['transport']
			|| ! empty( $email['from_email'] ) || ! empty( $email['smtp']['host'] ) ) return;
		// An existing dedicated SMTP plugin is eligible after controlled migration.
		foreach ( (array) get_option( 'active_plugins', [] ) as $plugin ) {
			if ( preg_match( '/smtp|mailer/i', (string) $plugin ) ) return;
		}
		$status = self::status();
		if ( ! $status ) return;
		$email['enabled'] = true;
		$email['transport'] = 'managed';
		$email = array_replace( $email, $status );
		if ( is_array( get_option( DSA_OPTION_SETTINGS, null ) ) ) $settings->update_selected( [ 'email' => $email ] );
		else $settings->update( [ 'email' => $email ] );
		delete_option( 'dsa_email_last_test' );
	}

	/** Forward the campaign unsubscribe headers when the enrolled transport supports them. */
	public static function message( array $mail, bool $campaigns, bool $replies = false ): ?array {
		$to = $mail['to'] ?? [];
		$to = is_array( $to ) ? array_values( $to ) : [ $to ];
		$subject = $mail['subject'] ?? null;
		$body = $mail['message'] ?? null;
		if ( count( $to ) !== 1 || ! is_string( $to[0] ) || ! is_email( $to[0] ) || ! empty( $mail['attachments'] )
			|| ! empty( $mail['embeds'] ) || ! is_string( $subject ) || '' === $subject || strlen( $subject ) > 240
			|| preg_match( '/[\r\n]/', $subject ) || ! is_string( $body ) || '' === $body || strlen( $body ) > 65536 ) return null;
		$type = null;
		$unsubscribe = null;
		$one_click = false;
		$reply_to = null;
		$headers = $mail['headers'] ?? [];
		$headers = is_array( $headers ) ? $headers : preg_split( '/\r?\n/', (string) $headers );
		foreach ( array_filter( $headers ) as $header ) {
			if ( ! is_string( $header ) || preg_match( '/[\r\n]/', $header ) ) return null;
			$header = trim( $header );
			if ( null === $type && preg_match( '/\AContent-Type:[ \t]*text\/(plain|html)(?:;[ \t]*charset[ \t]*=[ \t]*["\']?[a-z0-9-]+["\']?)?\z/i', $header, $match ) ) {
				$type = 'html' === strtolower( $match[1] ) ? 'html' : 'text';
			} elseif ( $campaigns && null === $unsubscribe && preg_match( '~\AList-Unsubscribe:[ \t]*<(https://[^\s<>]{1,2040})>\z~i', $header, $match ) ) {
				$unsubscribe = $match[1];
			} elseif ( $campaigns && ! $one_click && preg_match( '/\AList-Unsubscribe-Post:[ \t]*List-Unsubscribe=One-Click\z/i', $header ) ) {
				$one_click = true;
			} elseif ( $replies && null === $reply_to && preg_match( '/\AReply-To:[ \t]*([^<>]*)\z/i', $header, $match ) && is_email( trim( $match[1] ) ) ) {
				$reply_to = [ 'email'=>trim( $match[1] ), 'name'=>'' ];
			} elseif ( $replies && null === $reply_to && preg_match( '/\AReply-To:[ \t]*([^<>]{0,120})<([^<>]+)>\z/i', $header, $match ) && is_email( trim( $match[2] ) ) ) {
				$reply_to = [ 'email'=>trim( $match[2] ), 'name'=>sanitize_text_field( trim( $match[1], " \t\"" ) ) ];
			} else {
				return null;
			}
		}
		if ( $one_click !== ( null !== $unsubscribe ) ) return null;
		$message = [ 'to'=>$to[0], 'subject'=>$subject, ( $type ?? 'text' )=>$body ];
		if ( null !== $unsubscribe ) $message['unsubscribe'] = $unsubscribe;
		if ( null !== $reply_to ) $message['replyTo'] = $reply_to;
		return $message;
	}

	public static function send( array $message ): bool {
		return null !== PhoneKey_Bridge::managed_email( [ ...$message, 'requestId'=>wp_generate_password( 32, false, false ) ] );
	}
}
