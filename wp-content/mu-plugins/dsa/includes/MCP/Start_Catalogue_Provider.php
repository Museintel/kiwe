<?php
namespace DSA\MCP;

use DSA\Access\Continuity_App_Service;
use DSA\Commerce\MCP_Store_Authoring;

if ( ! defined( 'ABSPATH' ) ) exit;

/** One reviewed native draft at a time for a Start interview. */
final class Start_Catalogue_Provider {
	public const SCOPE = 'mcp.start.intake.catalogue';
	private const TYPES = [ 'service', 'product' ];

	public static function operations( Operation_Registry $registry ): array {
		$provider = new self( new Setup_Service( $registry ) );
		$text = static fn( int $max ): array => [ 'type'=>'string', 'maxLength'=>$max ];
		$shape = static fn( array $properties, array $required ): array => [
			'type'=>'object', 'properties'=>$properties, 'required'=>$required, 'additionalProperties'=>false,
		];
		$common = [ 'key'=>$text( 64 ), 'name'=>$text( 200 ) ];
		$operations = [];
		foreach ( self::TYPES as $kind ) {
			$service = 'service' === $kind;
			$allowed = static fn(): bool => Setup_Service::context_allowed() && Native_Provider::controls_site()
				&& ( $service || ( class_exists( MCP_Store_Authoring::class ) && MCP_Store_Authoring::kind_allowed( 'create' ) ) );
			$input = $service
				? $shape( $common + [ 'summary'=>$text( 500 ) ], [ 'key', 'name' ] )
				: $shape( $common + [ 'type'=>[ 'type'=>'string', 'enum'=>[ 'physical', 'digital' ], 'maxLength'=>10 ],
					'price'=>$text( 13 ), 'category'=>$text( 100 ), 'weight'=>$text( 13 ), 'unit'=>$text( 2 ) ], [ 'key', 'name', 'type', 'price' ] );
			$operations[ self::SCOPE . '.' . $kind ] = [
				'scope'=>self::SCOPE, 'label'=>'Review a new ' . $kind . ' draft from Kiwe Start',
				'effect'=>'write', 'approval'=>'required', 'accessVersion'=>1, 'permission'=>$allowed, 'discoverPermission'=>$allowed,
				'inputSchema'=>$input, 'outputSchema'=>$shape( [ 'resultJson'=>$text( 6000 ) ], [ 'resultJson' ] ),
				'prepare'=>static fn( array $args ): array => $provider->plan( $kind, $args ),
				'current'=>static fn( array $args ): string => $provider->plan( $kind, $args )['nativeExpected'],
				'execute'=>static fn( array $args, string $expected ): array => $provider->save( $kind, $args, $expected ),
			];
		}
		return $operations;
	}

	public function __construct( private Setup_Service $setup ) {}

	private static function digest( array $input ): string {
		return hash( 'sha256', \DSA\Apps\Signed_Packet::canonical( $input ) );
	}

	private static function option( string $kind, string $key ): string {
		if ( ! preg_match( '/^[a-f0-9]{64}$/D', $key ) ) throw new \RuntimeException( 'Open the current interview record before continuing.' );
		return 'kiwe_intake_' . $kind . '_' . $key;
	}

	private function service( array $args, string $name ): array {
		$collection = ( new Continuity_App_Service() )->services_snapshot();
		if ( is_wp_error( $collection ) ) throw new \RuntimeException( 'Open the native Services workspace before saving.' );
		$mode = ! empty( $collection['recordMode'] ) ? 'service' : 'service-plan';
		$args = [ 'record'=>[ 'title'=>$name, 'stableId'=>'kiwe-start-' . substr( $args['key'], 0, 32 ),
			'summary'=>sanitize_textarea_field( $args['summary'] ?? '' ), 'status'=>'draft' ] ];
		$plan = $this->setup->prepare( $mode, $args );
		return [ 'name'=>$name, 'kind'=>$mode, 'args'=>$args, 'expected'=>$plan['nativeExpected'],
			'preview'=>[ 'name'=>$name, 'summary'=>$args['record']['summary'],
				'destination'=>'service' === $mode ? 'Services draft' : 'Service plan in Design Context' ] ];
	}

	private static function product( array $args, string $name ): array {
		$decimal = '/^(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,3})?$/D';
		$units = [ 'g', 'kg', 'oz', 'lbs' ];
		if ( ! preg_match( $decimal, $args['price'] ) || ! in_array( $args['type'], [ 'physical', 'digital' ], true ) ) {
			throw new \RuntimeException( 'Review the product type and price in your store currency.' );
		}
		$currency = get_woocommerce_currency();
		$native_unit = (string) get_option( 'woocommerce_weight_unit', 'kg' );
		if ( 'lb' === $native_unit ) $native_unit = 'lbs';
		$virtual = 'digital' === $args['type'];
		$weight = '';
		if ( isset( $args['weight'] ) || isset( $args['unit'] ) ) {
			$entered_unit = $args['unit'] ?? '';
			if ( 'lb' === $entered_unit ) $entered_unit = 'lbs';
			if ( $virtual || ! preg_match( $decimal, $args['weight'] ?? '' ) || ! in_array( $entered_unit, $units, true )
				|| ! in_array( $native_unit, $units, true ) ) throw new \RuntimeException( 'Review the physical shipping weight and unit.' );
			$weight = wc_format_decimal( wc_get_weight( (float) $args['weight'], $native_unit, $entered_unit ), 6, true );
		}
		$category_name = sanitize_text_field( $args['category'] ?? '' );
		$categories = [];
		if ( '' !== $category_name ) {
			$terms = get_terms( [ 'taxonomy'=>'product_cat', 'name'=>$category_name, 'hide_empty'=>false, 'number'=>2 ] );
			if ( is_wp_error( $terms ) || count( $terms ) !== 1 ) {
				throw new \RuntimeException( 'Choose one existing product category in Store, or skip the category question and assign it later.' );
			}
			$categories = [ (int) $terms[0]->term_id ];
			$category_name = $terms[0]->name;
		} else {
			$default_id = (int) get_option( 'default_product_cat', 0 );
			$default = $default_id > 0 ? get_term( $default_id, 'product_cat' ) : null;
			if ( $default && ! is_wp_error( $default ) ) {
				$categories = [ $default_id ];
				$category_name = $default->name;
			}
		}
		$price = wc_format_decimal( $args['price'] );
		$tax = get_taxonomy( 'product_cat' );
		if ( ! $tax || ! current_user_can( $tax->cap->assign_terms ) ) throw new \RuntimeException( 'You need permission to configure product categories.' );
		return [ 'name'=>$name, 'price'=>$price, 'virtual'=>$virtual, 'weight'=>$weight, 'categories'=>$categories,
			'preview'=>[ 'name'=>$name, 'price'=>$price . ' ' . $currency, 'type'=>$virtual ? 'Digital' : 'Physical',
				'shipping weight'=>'' !== $weight ? $weight . ' ' . $native_unit : '', 'category'=>$category_name, 'status'=>'Draft' ] ];
	}

	private function specification( string $kind, array $args ): array {
		$option = self::option( $kind, $args['key'] );
		$name = sanitize_text_field( $args['name'] );
		if ( '' === $name || preg_match_all( '/./us', $name ) > 200 ) throw new \RuntimeException( 'Enter a name for the draft.' );
		$saved = get_option( $option, null );
		$fingerprint = self::digest( $args );
		if ( is_array( $saved ) && ( $saved['fingerprint'] ?? '' ) !== $fingerprint ) {
			throw new \RuntimeException( 'Open the existing draft or pending creation in WordPress before changing it.' );
		}
		if ( 'product' === $kind && ! $saved ) {
			$matches = get_posts( [ 'post_type'=>'product', 'title'=>$name, 'post_status'=>[ 'publish','draft','private','pending','future' ],
				'numberposts'=>1, 'fields'=>'ids' ] );
			if ( $matches ) throw new \RuntimeException( 'A product already uses this name. Review that product in Store.' );
		}
		$details = 'product' === $kind ? self::product( $args, $name ) : $this->service( $args, $name );
		return [ $option, $saved, $fingerprint, $details ];
	}

	private function plan( string $kind, array $args ): array {
		[, $saved, $fingerprint, $details] = $this->specification( $kind, $args );
		return [
			'summary'=>'Review ' . $kind . ' draft', 'nativeExpected'=>self::digest( [ $saved, $fingerprint, $details ] ),
			'before'=>wp_json_encode( [ 'WordPress draft'=>$saved ? 'Review the existing draft or earlier result' : 'Create a new draft' ] ),
			'after'=>wp_json_encode( $details['preview'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), 'needsApproval'=>true,
		];
	}

	private static function checked_result( string $kind, array $value ): array {
		$id = $value['id'];
		if ( $id && ( 'draft' !== get_post_status( $id ) || ! current_user_can( 'edit_post', $id ) ) ) $value['status'] = 'check_wordpress';
		$path = 'product' === $kind ? 'edit.php?post_type=product' : 'admin.php?page=kiwe-services';
		$value['nativeUrl'] = admin_url( $id && current_user_can( 'edit_post', $id ) ? 'post.php?post=' . $id . '&action=edit' : $path );
		return [ 'resultJson'=>wp_json_encode( $value + [ 'schema'=>'kiwe.start-draft.v1', 'website'=>Urls::issuer(), 'kind'=>$kind ] ) ];
	}

	private static function store_write( MCP_Store_Authoring $store, string $kind, array $fields, ?int $id = null ): array {
		$args = [ 'fieldsJson'=>wp_json_encode( $fields ) ];
		if ( $id ) $args['id'] = $id;
		$plan = $store->prepare( $kind, $args );
		return json_decode( $store->apply( $kind, $args, $plan['nativeExpected'] )['resultJson'], true, 10, JSON_THROW_ON_ERROR );
	}

	private function save( string $kind, array $args, string $expected ): array {
		// WordPress keeps a durable reservation before the first writer. A lost
		// response or partial draft never becomes an automatic new creation.
		return Authoring_Service::mutate( 'start-intake:' . $args['key'], function() use ( $kind, $args, $expected ): array {
			[ $option, $saved, $fingerprint, $details ] = $this->specification( $kind, $args );
			if ( ! hash_equals( $expected, self::digest( [ $saved, $fingerprint, $details ] ) ) ) {
				throw new \RuntimeException( 'Read the current WordPress draft review again.' );
			}
			if ( is_array( $saved ) ) return self::checked_result( $kind, $saved['result'] );
			$result = [ 'id'=>0, 'status'=>'check_wordpress', 'name'=>$details['name'] ];
			if ( ! add_option( $option, [ 'fingerprint'=>$fingerprint, 'result'=>$result ], '', false ) ) {
				throw new \RuntimeException( 'Check the current WordPress draft receipt before continuing.' );
			}
			try {
				if ( 'service' === $kind ) {
					$receipt = $this->setup->apply( $details['kind'], $details['args'], $details['expected'] );
					$record = json_decode( $receipt['resultJson'], true, 10, JSON_THROW_ON_ERROR )['record'];
					$result['id'] = (int) ( $record['recordId'] ?? 0 );
					if ( $record['title'] !== $details['name'] || 'draft' !== $record['status'] ) throw new \RuntimeException( 'Read the native service draft.' );
					$result['status'] = $result['id'] ? 'draft' : 'planned';
				} else {
					$store = new MCP_Store_Authoring();
					$draft = self::store_write( $store, 'create', [ 'name'=>$details['name'], 'type'=>'simple' ] );
					$result['id'] = (int) ( $draft['id'] ?? 0 );
					if ( $result['id'] < 1 || 'draft' !== $draft['status'] ) throw new \RuntimeException( 'Read the new native product draft.' );
					update_option( $option, [ 'fingerprint'=>$fingerprint, 'result'=>$result ], false );
					self::store_write( $store, 'save', [ 'price'=>$details['price'], 'categories'=>$details['categories'], 'status'=>'draft' ], $result['id'] );
					if ( $details['virtual'] || '' !== $details['weight'] ) {
						self::store_write( $store, 'delivery', [ 'virtual'=>$details['virtual'], 'weight'=>$details['weight'] ], $result['id'] );
					}
					$product = wc_get_product( $result['id'] );
					if ( ! $product || $product->get_name( 'edit' ) !== $details['name'] || 'draft' !== $product->get_status( 'edit' )
						|| (float) $product->get_regular_price( 'edit' ) !== (float) $details['price']
						|| (bool) $product->get_virtual( 'edit' ) !== $details['virtual']
						|| (float) $product->get_weight( 'edit' ) !== (float) $details['weight']
						|| $details['categories'] !== array_values( array_map( 'intval', $product->get_category_ids( 'edit' ) ) ) ) {
						throw new \RuntimeException( 'Review the new product in Store.' );
					}
					$result['status'] = 'draft';
				}
			} catch ( \Throwable ) {
				// The draft may exist. Preserve the reservation and the known ID.
			}
			$receipt = [ 'fingerprint'=>$fingerprint, 'result'=>$result ];
			update_option( $option, $receipt, false );
			$stored = get_option( $option );
			if ( $stored !== $receipt ) $result['status'] = 'check_wordpress';
			return self::checked_result( $kind, $result );
		} );
	}
}
