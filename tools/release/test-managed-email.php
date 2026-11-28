<?php
declare(strict_types=1);

namespace DSA {
	final class Settings {
		public function all(): array { return [ 'email' => $GLOBALS['email'] ]; }
		public function defaults(): array { return $this->all(); }
		public function update( array $values ): void { $GLOBALS['email'] = $values['email']; }
		public function update_selected( array $values ): void { $this->update( $values ); }
		public function compare_and_update_selected( array $expected, array $values ): bool {
			if ( $expected !== $this->all() ) return false;
			$this->update( $values );
			return true;
		}
	}
}

namespace DSA\Site {
	final class Site_Identity_Service {
		public static function store_email(): string { return $GLOBALS['businessContact']; }
	}
}

namespace {
	use DSA\Communications\Email_Service;
	use DSA\Communications\Managed_Email_Transport as Managed;
	use DSA\Communications\Sender_Handoff_Service as Handoff;

	define( 'ABSPATH', __DIR__ );
	define( 'DSA_OPTION_SETTINGS', 'native_settings' );
	$email = [ 'enabled'=>false, 'transport'=>'wordpress', 'from_email'=>'', 'smtp'=>[ 'host'=>'' ] ];
	$plugins = [];
	$caps = [];
	$calls = [];
	$default = true;
	$status = 200;
	$sender = 'fixture@kiwelaunch.com';
	$campaigns = false;
	$replies = false;
	$businessContact = 'business@example.invalid';
	class WC_Email { public function __construct( private bool $customer ) {} public function is_customer_email(): bool { return $this->customer; } }
	class WP_Error { public function __construct( $code, private string $message ) {} public function get_error_message(): string { return $this->message; } }
	function __( $value, $domain = '' ) { return $value; }
	function is_wp_error( $value ) { return $value instanceof WP_Error; }
	function get_option( $key, $fallback = null ) {
		return match ( $key ) {
			'active_plugins' => $GLOBALS['plugins'],
			DSA_OPTION_SETTINGS => [ 'email'=>$GLOBALS['email'] ],
			default => $fallback,
		};
	}
	function get_transient( $key ) { return $GLOBALS['transients'][$key] ?? false; }
	function delete_transient( $key ) { unset( $GLOBALS['transients'][$key] ); }
	function get_current_user_id() { return $GLOBALS['actor'] ?? 1; }
	function wp_salt( $scheme ) { return 'fixture-salt'; }
	function wp_cache_delete( ...$args ) {}
	function wp_cache_get( ...$args ) { return false; }
	function admin_url( $path ) { return 'https://example.invalid/wp-admin/' . $path; }
	function update_option( $key, $value ) { $GLOBALS['failure'] = $value; }
	function delete_option( $key ) {}
	function get_current_blog_id() { return 1; }
	function home_url() { return 'https://example.invalid/'; }
	function untrailingslashit( $value ) { return rtrim( $value, '/' ); }
	function pk_settings() { return []; }
	function pk_website_setup_is_default( $settings ) { return $GLOBALS['default']; }
	function pk_default_whatsapp_gateway_url() { return 'https://key.kiwelaunch.com/v1/otp'; }
	function pk_gateway_signed_headers( $settings, $body ) { return [ 'X-Kiwe-Key-Signature'=>'fixture' ]; }
	function wp_json_encode( $value ) { return json_encode( $value ); }
	function wp_parse_args( $values, $defaults ) { return array_replace( $defaults, $values ); }
	function wp_safe_remote_post( $url, $args ) {
		$GLOBALS['calls'][] = [ $url, $args ];
		return [ 'status'=>$GLOBALS['status'], 'body'=>json_encode( [
			'ok'=>true, 'fromEmail'=>$GLOBALS['sender'], 'campaigns'=>$GLOBALS['campaigns'], 'replyTo'=>$GLOBALS['replies'],
		] ) ];
	}
	function wp_remote_retrieve_response_code( $response ) { return $response['status']; }
	function wp_remote_retrieve_body( $response ) { return $response['body']; }
	function wp_generate_password( $length, ...$unused ) { return str_repeat( 'a', $length ); }
	function is_email( $value ) { return filter_var( $value, FILTER_VALIDATE_EMAIL ); }
	function sanitize_text_field( $value ) { return strip_tags( $value ); }
	function wp_get_upload_dir() { return ['basedir'=>$GLOBALS['pdfDir']??'']; }
	function wp_normalize_path($path) { return str_replace('\\','/',$path); }
	function trailingslashit($path) { return rtrim($path,'/') . '/'; }
	function current_time( $kind ) { return 'fixture'; }
	function current_user_can( $cap ) { return in_array( $cap, $GLOBALS['caps'], true ); }
	function proof( bool $ok, string $label ): void { if ( ! $ok ) throw new RuntimeException( $label ); }
	$core = dirname( __DIR__, 2 ) . '/wp-content/mu-plugins/dsa/includes/Communications/';
	require dirname( $core ) . '/PhoneKey/PhoneKey_Bridge.php';
	require $core . 'Managed_Email_Transport.php';
	require $core . 'Email_Service.php';
	require $core . 'Sender_Handoff_Service.php';
	$service = new Email_Service( new \DSA\Settings() );

	$plugins = [ 'wp-mail-smtp/wp_mail_smtp.php' ];
	Managed::enroll_default();
	proof( 'wordpress' === $email['transport'], 'Keep the active SMTP plugin during rehearsal.' );
	$plugins = [];
	$default = false;
	Managed::enroll_default();
	proof( 'wordpress' === $email['transport'], 'A nonstandard Key gateway must never receive a managed mail request.' );
	$default = true;
	Managed::enroll_default();
	proof( $email['enabled'] && 'managed' === $email['transport'] && $sender === $email['from_email'], 'Verified fresh enrollment turns on the real managed sender.' );
	$payload = [ 'to'=>'buyer@example.invalid', 'subject'=>'Verification', 'message'=>'A test account email' ];
	$status = 202;
	proof( true === $service->send_managed( null, $payload ), 'A native account message uses the managed transport.' );
	[ $url, $request ] = end( $calls );
	proof( 'https://key.kiwelaunch.com/v1/email' === $url && 'https://example.invalid' === $request['headers']['Origin']
		&& json_decode( $request['body'], true )['text'] === $payload['message'] && 0 === $request['redirection'], 'Use the exact fixed Key route and site origin.' );
	$unsubscribe = 'https://example.invalid/stop';
	$campaign = $payload + [ 'headers'=>[
		'Content-Type: text/html; charset=UTF-8',
		'List-Unsubscribe: <' . $unsubscribe . '>',
		'List-Unsubscribe-Post: List-Unsubscribe=One-Click',
	] ];
	$before = count( $calls );
	proof( null === $service->send_managed( null, $campaign ) && $before === count( $calls ), 'A provider without header support leaves the campaign to native mail.' );
	$email = [ 'enabled'=>false, 'transport'=>'wordpress', 'from_email'=>'', 'smtp'=>[ 'host'=>'' ] ];
	$campaigns = true;
	$replies = true;
	$status = 200;
	Managed::enroll_default();
	proof( ! empty( $email['managed_campaigns'] ), 'Enroll campaign mail only after Key confirms support.' );
	$status = 202;
	proof( true === $service->send_managed( null, $campaign ), 'A campaign sends through the enrolled managed transport.' );
	$sent = json_decode( end( $calls )[1]['body'], true );
	proof( $unsubscribe === $sent['unsubscribe'] && $payload['message'] === $sent['html'], 'Managed mail preserves the approved campaign URL and HTML.' );
	$before = count( $calls );
	proof( null === $service->send_managed( null, $payload + [ 'headers'=>[ 'List-Unsubscribe: <' . $unsubscribe . '>' ] ] )
		&& $before === count( $calls ), 'A partial unsubscribe header pair stays with native mail.' );
	$header = 'Reply-To: Business <' . $businessContact . '>';
	proof( true === $service->send_managed( null, $payload + [ 'headers'=>[ $header ] ] ), 'Forward a single ordinary reply address through SMTP.' );
	$sent = json_decode( end( $calls )[1]['body'], true );
	proof( [ 'email'=>$businessContact, 'name'=>'Business' ] === $sent['replyTo'], 'Keep the business reply address separate from the verified sender.' );
	proof( null === Managed::message( $payload + [ 'headers'=>[ "Reply-To: support@example.invalid\r\nBcc: hidden@example.invalid" ] ], true, true ), 'Reject folded envelope header injection.' );
	proof( $service->woo_customer_reply_enabled( false, new WC_Email( true ) )
		&& $businessContact === $service->woo_customer_reply_address( 'old@example.invalid', new WC_Email( true ) ), 'Use the current Design Context email for Woo customer replies.' );
	proof( 'native@example.invalid' === $service->woo_customer_reply_address( 'native@example.invalid', new WC_Email( false ) ), 'Keep staff order reply routing.' );
	$businessContact = '';
	proof( ! $service->woo_customer_reply_enabled( false, new WC_Email( true ) ), 'An unconfigured contact does not override Woo settings.' );
	$status = 429;
	proof( false === $service->send_managed( null, $payload ) && ! empty( $GLOBALS['failure']['message'] ), 'A failed provider call cannot claim delivery.' );
	$email = [ 'enabled'=>true, 'transport'=>'wordpress', 'sender_choice'=>true, 'from_email'=>'', 'smtp'=>[ 'host'=>'' ] ];
	Managed::enroll_default();
	proof( 'wordpress' === $email['transport'], 'An explicit local transport choice survives re-enrollment.' );
	$caps = [ 'kiwe_manage_notification_policy' ];
	proof( ! Email_Service::can_manage(), 'Notification-only staff cannot change the sender.' );
	$caps[] = 'kiwe_manage_team';
	proof( Email_Service::can_manage(), 'A client Administrator can configure the sender.' );
	$email = ['enabled'=>true,'transport'=>'managed','from_email'=>$sender];
	$businessContact = 'mail@example.invalid';
	$code = 'aabbccdd12345678';
	$fingerprint = static fn (array $value) => hash_hmac('sha256', serialize($value), wp_salt('auth'));
	$candidate = ['enabled'=>true,'transport'=>'smtp','from_email'=>$businessContact,'verified_handoff'=>true,'smtp'=>['password'=>'ciphertext']];
	$transients['dsa_pending_email_sender'] = ['user'=>1,'code'=>$fingerprint([$code]),'expected'=>$fingerprint($email),'email'=>$candidate];
	$settings = new \DSA\Settings();
	$projection = Handoff::status();
	proof( $projection['pendingEmail'] === $businessContact && !str_contains(wp_json_encode($projection), 'ciphertext'), 'The MCP status omits SMTP secrets.' );
	$actor = 2;
	proof( Handoff::confirm($settings,$code) === 'expired' && Handoff::status()['pendingEmail'] === '', 'A different acting user cannot see or confirm the pending sender.' );
	$actor = 1;
	proof( Handoff::confirm($settings,'0000000000000000') === 'invalid-code' && $email['transport'] === 'managed', 'A wrong code keeps the managed sender.' );
	$businessContact = 'changed@example.invalid';
	proof( Handoff::confirm($settings,$code) === 'expired' && $email['transport'] === 'managed', 'A changed contact rejects the prior sender request.' );
	$businessContact = $candidate['from_email'];
	$email['from_name'] = 'Changed';
	proof( Handoff::confirm($settings,$code) === 'changed' && $email['transport'] === 'managed', 'A stale request cannot overwrite an email settings edit.' );
	unset($email['from_name']);
	proof( Handoff::confirm($settings,$code) === 'verified' && $email === $candidate && Handoff::required($email), 'The verified SMTP settings become active.' );
	proof( Handoff::confirm($settings,$code) === 'expired', 'A verification code is single-use.' );
	$pdfDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kiwe-mail-' . bin2hex(random_bytes(6));
	mkdir($pdfDir, 0700);
	$pdfPath = $pdfDir . DIRECTORY_SEPARATOR . 'Invoice-01.pdf';
	$oversize = $pdfDir . DIRECTORY_SEPARATOR . 'Oversize.pdf';
	$data = "%PDF-1.4\nKiwe fixture\n%%EOF";
	file_put_contents($pdfPath, $data);
	file_put_contents($oversize, "%PDF-" . str_repeat('a', 512 * 1024));
	try {
		$invoice = $payload + ['attachments'=>[$pdfPath], 'headers'=>['Reply-To: billing@example.invalid']];
		proof(Managed::message($invoice, false, true) === null, 'Older gateways use the native attachment path.');
		$attached = Managed::message($invoice, false, true, true);
		proof(($attached['attachment'] ?? null) === ['name'=>'Invoice-01.pdf','data'=>base64_encode($data)]
			&& $attached['replyTo']['email'] === 'billing@example.invalid', 'Only the PDF bytes and safe filename cross the gateway.');
		proof(Managed::message(array_replace($invoice,['attachments'=>[$oversize]]),false,true,true) === null, 'Oversize PDF falls back to the native mail path.');
		$origUpload = $pdfDir;
		$pdfDir = __DIR__;
		proof(Managed::message($invoice,false,true,true) === null, 'A PDF outside this site’s uploads never crosses the gateway.');
		$pdfDir = $origUpload;
	} finally {
		unlink($pdfPath);
		unlink($oversize);
		rmdir(dirname($pdfPath));
	}
	echo "31 managed email and sender handoff assertions passed. HTTP transport simulated.\n";
}
