<?php
namespace DSA\MCP;

use DSA\Onboarding\Context_Write_Coordinator;
use DSA\Onboarding\Design_Context_Profile_Service;

if ( ! defined( 'ABSPATH' ) ) exit;

/** Start's bounded interview projection and native review. */
final class Start_Intake_Provider {
	public const READ_SCOPE = 'mcp.start.intake.read';
	public const READ = 'mcp.start.intake.read';
	public const SAVE = 'mcp.start.intake.save';
	private const FIELDS = [
		'identity' => [ 'siteName', 'industrySector', 'industry', 'logoId' ],
		'contact'  => [ 'contact.phone', 'contact.email', 'contact.whatsappSameAsPhone', 'contact.whatsapp',
			'contact.address.line1', 'contact.address.city', 'contact.address.state', 'contact.address.postcode', 'contact.address.country' ],
		'story'    => [ 'identity.description', 'audience.primary', 'seo.primaryGoal', 'audience.locations', 'seo.searchIntent', 'about.usp' ],
		'brand'    => [ 'brand.colors.brand', 'brand.colors.accent' ],
	];
	private const LIMITS = [
		'siteName'=>200, 'industry'=>200, 'identity.description'=>400, 'audience.primary'=>300,
		'audience.locations'=>200, 'seo.searchIntent'=>240, 'about.usp'=>400, 'contact.address.line1'=>200,
		'contact.address.city'=>200, 'contact.address.state'=>100, 'contact.address.postcode'=>24,
	];

	public static function operations( Operation_Registry $registry ): array {
		$service = new self( new Setup_Service( $registry ) );
		$area = [ 'type'=>'string', 'enum'=>array_keys( self::FIELDS ), 'maxLength'=>10 ];
		$input = [ 'type'=>'object', 'properties'=>[ 'area'=>$area ], 'required'=>[ 'area' ], 'additionalProperties'=>false ];
		$output = [ 'type'=>'object', 'properties'=>[ 'resultJson'=>[ 'type'=>'string', 'maxLength'=>6000 ] ],
			'required'=>[ 'resultJson' ], 'additionalProperties'=>false ];
		$allowed = static fn(): bool => Setup_Service::context_allowed() && Native_Provider::controls_site();
		$common = [ 'accessVersion'=>1, 'permission'=>$allowed, 'discoverPermission'=>$allowed, 'outputSchema'=>$output ];
		$write = $input;
		$write['properties']['fieldsJson'] = [ 'type'=>'string', 'maxLength'=>4000 ];
		$write['required'][] = 'fieldsJson';
		return [
			self::READ => $common + [ 'scope'=>self::READ_SCOPE, 'label'=>'Read public business details for the Start interview',
				'effect'=>'read', 'approval'=>'none', 'inputSchema'=>$input,
				'execute'=>static fn( array $args ): array => $service->receipt( $service->snapshot( $args['area'] ) ) ],
			self::SAVE => $common + [ 'scope'=>'mcp.start.context', 'label'=>'Review one group of public business details from Kiwe Start',
				'effect'=>'write', 'approval'=>'required', 'inputSchema'=>$write,
				'prepare'=>static fn( array $args ): array => $service->plan( $args ),
				'current'=>static fn( array $args ): string => $service->plan( $args )['nativeExpected'],
				'execute'=>static fn( array $args, string $expected ): array => $service->save( $args, $expected ) ],
		];
	}

	public function __construct( private Setup_Service $setup ) {}

	private function receipt( array $data ): array {
		$json = wp_json_encode( $data );
		if ( ! is_string( $json ) || strlen( $json ) > 6000 ) throw new \RuntimeException( 'Open Design Context for these business details.' );
		return [ 'resultJson'=>$json ];
	}

	private function snapshot( string $area ): array {
		$values = [];
		$fields = self::FIELDS[ $area ];
		$first = $this->setup->read( [ 'area'=>$area ], 'brand' === $area ? [ 'brand.colors' ] : $fields );
		$pages = [ $first ];
		if ( $first['hasMore'] ) $pages[] = $this->setup->read( [ 'area'=>$area, 'page'=>2 ], $fields );
		if ( 'brand' === $area ) {
			$values = array_fill_keys( $fields, '' );
			foreach ( self::palette_field( $first ) as $role=>$swatch ) {
				$key = 'brand.colors.' . $role;
				if ( array_key_exists( $key, $values ) ) $values[$key] = $swatch['hex'];
			}
		}
		foreach ( $pages as $page ) {
			if ( $page['expected'] !== $first['expected'] ) throw new \RuntimeException( 'Open the current Design Context before reviewing changes.' );
			foreach ( $page['fields'] as $field ) {
				if ( ! in_array( $field['path'], $fields, true ) || $field['needsNativeRead'] ) continue;
				$value = json_decode( $field['valueJson'], true, 5, JSON_THROW_ON_ERROR );
				if ( is_bool( $value ) || is_int( $value ) || ( is_string( $value ) && strlen( $value ) <= 1600 ) ) {
					$values[ $field['path'] ] = $value;
				}
			}
		}
		return [
			'schema'=>'kiwe.start-intake.v1', 'website'=>Urls::issuer(), 'area'=>$area,
			'expected'=>$first['expected'], 'values'=>$values,
			'store'=>\DSA\Apps\Store_App_Service::enabled(),
		];
	}

	private static function normalized( string $field, $value ) {
		if ( 'contact.whatsappSameAsPhone' === $field && is_bool( $value ) ) return $value;
		if ( ! is_string( $value ) ) throw new \RuntimeException( 'Enter the supported business details.' );
		if ( isset( self::LIMITS[ $field ] ) ) {
			$value = in_array( $field, [ 'identity.description', 'audience.primary', 'audience.locations', 'about.usp' ], true )
				? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
			$length = preg_match_all( '/./us', $value );
			if ( 'seo.searchIntent' === $field ) $length = strlen( $value );
			if ( $length > 0 && $length <= self::LIMITS[ $field ] ) return $value;
		} elseif ( in_array( $field, self::FIELDS['brand'], true ) && preg_match( '/^#[a-f0-9]{6}$/iD', $value ) ) {
			return strtolower( $value );
		} elseif ( 'industrySector' === $field && in_array( $value, Design_Context_Profile_Service::identity_fields()['industrySector']['options'], true ) && '' !== $value ) {
			return $value;
		} elseif ( 'seo.primaryGoal' === $field && in_array( $value, [ 'buy', 'contact', 'book', 'visit', 'subscribe', 'donate', 'read' ], true ) ) {
			return $value;
		} elseif ( 'contact.email' === $field && strlen( $value ) <= 254 && is_email( $value ) && sanitize_email( $value ) === $value ) {
			return $value;
		} elseif ( in_array( $field, [ 'contact.phone', 'contact.whatsapp' ], true ) &&
			( ( 'contact.whatsapp' === $field && '' === $value ) || preg_match( '/^\+[1-9][0-9]{6,14}$/D', $value ) ) ) {
			return $value;
		} elseif ( 'contact.address.country' === $field && preg_match( '/^[A-Z]{2}$/D', $value ) ) {
			return $value;
		}
		throw new \RuntimeException( 'Check the value for ' . $field . ' before reviewing these details.' );
	}

	private static function palette_field( array $read ): array {
		$field = $read['fields'][0] ?? [];
		if ( ( $field['path'] ?? '' ) !== 'brand.colors' || ! empty( $field['needsNativeRead'] ) ) {
			throw new \RuntimeException( 'Review the current palette in WordPress Brand settings.' );
		}
		$data = json_decode( $field['valueJson'], true, 6, JSON_THROW_ON_ERROR );
		if ( ! is_array( $data ) || ! array_is_list( $data ) || count( $data ) > 5 ) {
			throw new \RuntimeException( 'Review the current palette in WordPress Brand settings.' );
		}
		$roles = [];
		foreach ( $data as $swatch ) {
			$role = $swatch['role'] ?? '';
			$hex = $swatch['hex'] ?? '';
			if ( ! in_array( $role, [ 'brand','accent','hero','neutral','surface' ], true ) ||
				! is_string( $hex ) || ! preg_match( '/^#[a-f0-9]{3}(?:[a-f0-9]{3})?$/iD', $hex ) || isset( $roles[ $role ] ) ) {
				throw new \RuntimeException( 'Review the current palette in WordPress Brand settings.' );
			}
			if ( strlen( $hex ) === 4 ) $hex = '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3];
			$swatch['hex'] = strtolower( $hex );
			$roles[ $role ] = $swatch;
		}
		return $roles;
	}

	private function save_palette( array $changes, string $expected ): void {
		$read = $this->setup->read( [ 'area'=>'brand' ], [ 'brand.colors' ] );
		if ( ! hash_equals( $expected, $read['expected'] ) ) {
			throw new \RuntimeException( 'Review the current palette in WordPress Brand settings.' );
		}
		$palette = self::palette_field( $read );
		foreach ( $changes as $path=>$hex ) {
			$role = substr( $path, strlen( 'brand.colors.' ) );
			$palette[$role] = array_replace( $palette[$role] ?? [], [ 'role'=>$role, 'hex'=>$hex ] );
		}
		$this->setup->apply( 'context', [
			'area'=>'brand', 'field'=>'brand.colors', 'valueJson'=>wp_json_encode( array_values( $palette ) ),
		], $expected );
	}

	private function proposal( array $args ): array {
		$area = $args['area'];
		$original = $this->snapshot( $area );
		$input = json_decode( $args['fieldsJson'], true, 5, JSON_THROW_ON_ERROR );
		if ( ! is_array( $input ) || ! $input || array_diff( array_keys( $input ), array_diff( self::FIELDS[ $area ], [ 'logoId' ] ) ) ) {
			throw new \RuntimeException( 'Choose the public details offered by this interview.' );
		}
		$changes = [];
		foreach ( self::FIELDS[ $area ] as $field ) {
			if ( ! array_key_exists( $field, $input ) ) continue;
			if ( ! array_key_exists( $field, $original['values'] ) ) throw new \RuntimeException( 'Review this field in native Design Context.' );
			if ( $original['store'] && str_starts_with( $field, 'contact.address.' ) ) throw new \RuntimeException( 'Review your store address in WordPress so its delivery details stay in sync.' );
			$changes[ $field ] = self::normalized( $field, $input[ $field ] );
		}
		if ( isset( $changes['contact.whatsapp'] ) && ( $changes['contact.whatsappSameAsPhone'] ?? null ) !== false ) {
			throw new \RuntimeException( 'Review the WhatsApp contact choice together with the number.' );
		}
		return [ $original, $changes ];
	}

	private function plan( array $args ): array {
		[ $original, $changes ] = $this->proposal( $args );
		return [
			'summary'=>'Review public business details · ' . $args['area'],
			'nativeExpected'=>$original['expected'],
			'before'=>wp_json_encode( array_intersect_key( $original['values'], $changes ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
			'after'=>wp_json_encode( $changes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), 'needsApproval'=>true,
		];
	}

	private function save( array $args, string $expected ): array {
		$area = $args['area'];
		$saved = Context_Write_Coordinator::run( function() use ( $expected, $area, $args ): array {
			[ $current, $changes ] = $this->proposal( $args );
			if ( ! hash_equals( $expected, $current['expected'] ) ) throw new \RuntimeException( 'Review the current WordPress details before saving.' );
			if ( 'identity' === $area ) {
				$result = ( new Design_Context_Profile_Service() )->save_identity_changes( $changes, $expected, get_current_user_id() );
				if ( is_wp_error( $result ) ) throw new \RuntimeException( $result->get_error_message() );
			} elseif ( 'brand' === $area ) {
				if ( array_intersect_key( $current['values'], $changes ) !== $changes ) $this->save_palette( $changes, $expected );
			} else {
				foreach ( $changes as $field => $value ) {
					if ( ( $current['values'][ $field ] ?? null ) === $value ) continue;
					$this->setup->apply( 'context', [ 'area'=>$area, 'field'=>$field, 'valueJson'=>wp_json_encode( $value ) ], $current['expected'] );
					$current = $this->snapshot( $area );
				}
			}
			$actual = $this->snapshot( $area );
			foreach ( $changes as $field => $value ) {
				if ( ( $actual['values'][ $field ] ?? null ) !== $value ) {
					throw new \RuntimeException( 'Review the current Design Context before trying this change again.' );
				}
			}
			$actual['values'] = array_intersect_key( $actual['values'], $changes );
			return $actual + [ 'status'=>'saved' ];
		} );
		if ( is_wp_error( $saved ) ) throw new \RuntimeException( $saved->get_error_message() );
		return $this->receipt( $saved );
	}
}
