<?php

namespace DSA\Communications;

use DSA\Settings;
use DSA\PhoneKey\PhoneKey_Bridge;

if ( ! defined( 'ABSPATH' ) ) exit;

/** Uses the enrolled website's Key credential. Mailbox access stays on Key. */
final class Managed_Email_Transport {
	private const MAX_PDF_BYTES = 512 * 1024;
	public static function status(): array {
		$status = PhoneKey_Bridge::managed_email();
		$from = $status['fromEmail'] ?? '';
		if ( ! is_string( $from ) || ! is_email( $from ) || ! str_ends_with( strtolower( $from ), '@kiwelaunch.com' ) ) return [];
		return [
			'from_email' => strtolower( $from ),
			'managed_campaigns' => true === ( $status['campaigns'] ?? false ),
			'managed_replies' => true === ( $status['replyTo'] ?? false ),
			'managed_attachments' => true === ( $status['pdfAttachment'] ?? false ),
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
	public static function message( array $mail, bool $campaigns, bool $replies = false, bool $attachments = false ): ?array {
		$to = $mail['to'] ?? [];
		$to = is_array( $to ) ? array_values( $to ) : [ $to ];
		$subject = $mail['subject'] ?? null;
		$body = $mail['message'] ?? null;
		if ( count( $to ) !== 1 || ! is_string( $to[0] ) || ! is_email( $to[0] )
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
		if ( ! empty( $mail['attachments'] ) ) {
			$attachment = $attachments ? self::pdf_attachment( $mail['attachments'] ) : null;
			if ( null === $attachment ) return null;
			$message['attachment'] = $attachment;
		}
		return $message;
	}

	/** Read only a bounded PDF from the originating site's own uploads directory. */
	private static function pdf_attachment( $paths ): ?array {
		$paths = is_string( $paths ) ? preg_split( '/\r?\n/', trim( $paths ) ) : $paths;
		if ( ! is_array( $paths ) || 1 !== count( $paths ) ) return null;
		$file = reset( $paths );
		if ( ! is_string( $file ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9_. -]{0,99}\.pdf\z/iD', basename( $file ) ) ) return null;
		$uploads = wp_get_upload_dir();
		$base = ! empty( $uploads['basedir'] ) && is_string( $uploads['basedir'] ) ? realpath( $uploads['basedir'] ) : false;
		$path = realpath( $file );
		if ( ! $base || ! $path || ! str_starts_with( wp_normalize_path( $path ), trailingslashit( wp_normalize_path( $base ) ) ) || ! is_file( $path ) ) return null;
		$data = @file_get_contents( $path, false, null, 0, self::MAX_PDF_BYTES + 1 );
		if ( ! is_string( $data ) || strlen( $data ) > self::MAX_PDF_BYTES || ! str_starts_with( $data, '%PDF-' ) ) return null;
		return [ 'name'=>basename( $file ), 'data'=>base64_encode( $data ) ];
	}

	public static function send( array $message ): bool {
		return null !== PhoneKey_Bridge::managed_email( [ ...$message, 'requestId'=>wp_generate_password( 32, false, false ) ] );
	}
}
