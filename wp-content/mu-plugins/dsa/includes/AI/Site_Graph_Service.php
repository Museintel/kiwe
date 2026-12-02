<?php

namespace DSA\AI;

use DSA\Design\Seam_Token_Service;
use DSA\Modules\Module_Registry;
use DSA\Onboarding\Design_Context_Profile_Service;
use DSA\Onboarding\Design_Context_Enhancement_Service;
use DSA\Settings;
use DSA\Site\Site_Identity_Service;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Site_Graph_Service {
	private const DEFAULT_SAMPLE_LIMIT = 8;
	private const MAX_SAMPLE_LIMIT = 24;

	public function __construct( private Settings $settings, private Module_Registry $modules ) {}

	public function graph( array $args = [] ): array {
		$sample_limit = isset( $args['sampleLimit'] ) ? absint( $args['sampleLimit'] ) : self::DEFAULT_SAMPLE_LIMIT;
		$sample_limit = max( 0, min( self::MAX_SAMPLE_LIMIT, $sample_limit ) );
		$public_only  = ! empty( $args['publicOnly'] );

		$settings = $this->settings->all();
		$dock     = isset( $settings['dock'] ) && is_array( $settings['dock'] ) ? $settings['dock'] : [];
		$tokens   = Seam_Token_Service::tokens_with_overrides( Seam_Token_Service::overrides_from_settings( $settings ) );
		$token_settings = isset( $settings['tokens'] ) && is_array( $settings['tokens'] ) ? $settings['tokens'] : [];
		$theme_style_settings = isset( $token_settings['bricks_theme_style'] ) && is_array( $token_settings['bricks_theme_style'] ) ? $token_settings['bricks_theme_style'] : [];
		$project_settings = Seam_Token_Service::sanitize_project_extensions( isset( $token_settings['project'] ) && is_array( $token_settings['project'] ) ? $token_settings['project'] : [] );

		return [
			'schema'        => 'kiwe.site-graph.v1',
			'generatedAt'   => gmdate( 'c' ),
			'site'          => $this->site_summary(),
			'designContext' => $this->design_context_summary(),
			'dynamicBindings' => \DSA\Bricks\Design_Context_Binding_Service::contract(),
			'wordpress'     => $this->wordpress_summary( $sample_limit, $public_only ),
			'woocommerce'   => $this->woocommerce_summary( $sample_limit, $public_only ),
			'bricks'        => $this->bricks_summary(),
			'customContent' => $this->custom_content_summary( $sample_limit, $public_only ),
			'connectors'    => $this->connectors_summary(),
			'kiwe'          => [
				'version'       => defined( 'DSA_VERSION' ) ? DSA_VERSION : '',
				'apps'          => \DSA\Apps\Runtime_Registry::capabilities(),
				'modules'       => $this->modules->manifest_contract( $dock ),
				'discussion'    => \DSA\Discussion\Discussion_Contract::export(),
				'forms'         => \DSA\Bricks\Form_Identity_Service::contract(),
				'links'         => \DSA\Link_Hub\Channel_Service::discovery(),
				'dock'          => $this->safe_setting_fragment( $dock, [ 'presentation', 'layout', 'focus_module', 'shape', 'orientation', 'items' ] ),
				'search'        => $this->safe_setting_fragment( isset( $settings['search'] ) && is_array( $settings['search'] ) ? $settings['search'] : [], [ 'context_aware', 'alphabet_enabled', 'product_add_enabled', 'bricks_bridge_enabled', 'families', 'custom_taxonomies' ] ),
				'bricksBridge'  => $this->safe_setting_fragment( isset( $settings['bricks'] ) && is_array( $settings['bricks'] ) ? $settings['bricks'] : [], [ 'dynamic_tags_enabled', 'dsa_icon_launcher_enabled', 'linked_products_controls_enabled', 'prefer_bricks_native_cart', 'quantity_stepper_enabled', 'stock_badge_enabled', 'verified_version' ] ),
				'tokenSummary'  => [
					'source'        => 'kiwe.universal',
					'profileLabel'  => sanitize_text_field( (string) ( $token_settings['profile_label'] ?? 'Kiwe Universal' ) ),
					'count'         => count( $tokens ),
					'counts'        => Seam_Token_Service::counts( $tokens ),
					'bricksAdditive' => true,
					'bricksThemeStyle' => [
						'enabled' => ! empty( $theme_style_settings['enabled'] ),
						'id'      => sanitize_key( (string) ( $theme_style_settings['id'] ?? 'kiwe-global-design' ) ),
						'label'   => sanitize_text_field( (string) ( $theme_style_settings['label'] ?? 'Kiwe Universal Design Tokens' ) ),
						'safeLanes' => [ 'typography', 'colors', 'links', 'general.siteBackground' ],
					],
					'project' => [
						'enabled'   => ! empty( $project_settings['enabled'] ),
						'id'        => sanitize_key( (string) ( $project_settings['id'] ?? '' ) ),
						'label'     => sanitize_text_field( (string) ( $project_settings['label'] ?? '' ) ),
						'variables' => count( is_array( $project_settings['variables'] ?? null ) ? $project_settings['variables'] : [] ),
						'classes'   => count( is_array( $project_settings['classes'] ?? null ) ? $project_settings['classes'] : [] ),
						'bricksCategory' => ! empty( $project_settings['label'] ) ? sprintf( 'Kiwe Project — %s', sanitize_text_field( (string) $project_settings['label'] ) ) : '',
					],
					'overrideNames' => array_keys( Seam_Token_Service::overrides_from_settings( $settings ) ),
				],
			],
			'bindingTargets' => $this->binding_targets(),
			'calibration'    => $this->calibration_profile(),
			'guardrails'     => [
				'readOnly'             => true,
				'publicDataOnly'        => $public_only,
				'noSecrets'            => true,
				'noVisitorState'       => true,
				'noMutationAuthority'  => true,
				'bricksOwnsPageData'   => true,
				'kiweOwnsAppShell'     => true,
				'woocommerceOwnsMoney' => true,
			],
		];
	}

	/**
	 * Return only deterministic builder-environment facts that an offline
	 * compiler needs to target this exact Bricks installation. The profile is
	 * deliberately content-free, secret-free, read-only, and non-authoritative.
	 */
	public function calibration_profile(): array {
		$global_classes   = defined( 'BRICKS_DB_GLOBAL_CLASSES' ) ? get_option( BRICKS_DB_GLOBAL_CLASSES, [] ) : get_option( 'bricks_global_classes', [] );
		$global_variables = defined( 'BRICKS_DB_GLOBAL_VARIABLES' ) ? get_option( BRICKS_DB_GLOBAL_VARIABLES, [] ) : get_option( 'bricks_global_variables', [] );
		$theme_styles     = defined( 'BRICKS_DB_THEME_STYLES' ) ? get_option( BRICKS_DB_THEME_STYLES, [] ) : get_option( 'bricks_theme_styles', [] );
		$element_manager  = defined( 'BRICKS_DB_ELEMENT_MANAGER' ) ? get_option( BRICKS_DB_ELEMENT_MANAGER, [] ) : get_option( 'bricks_element_manager', [] );
		$breakpoints      = class_exists( '\\Bricks\\Breakpoints' ) && is_callable( [ '\\Bricks\\Breakpoints', 'get_breakpoints' ] )
			? \Bricks\Breakpoints::get_breakpoints()
			: [];

		return [
			'schema'      => 'kiwe.sitegraph-calibration.v1',
			'generatedAt' => gmdate( 'c' ),
			'authority'   => [
				'readOnly'            => true,
				'mayMutateWordPress'  => false,
				'secretsIncluded'     => false,
				'contentIncluded'     => false,
				'visitorDataIncluded' => false,
			],
			'target'      => [
				'wordpressVersion' => sanitize_text_field( (string) get_bloginfo( 'version' ) ),
				'bricksVersion'    => defined( 'BRICKS_VERSION' ) ? sanitize_text_field( (string) BRICKS_VERSION ) : '',
				'kiweVersion'      => defined( 'DSA_VERSION' ) ? sanitize_text_field( (string) DSA_VERSION ) : '',
				'kiweActive'       => defined( 'DSA_VERSION' ),
				'woocommerceVersion' => defined( 'WC_VERSION' ) ? sanitize_text_field( (string) WC_VERSION ) : '',
				'woocommerceActive'  => class_exists( 'WooCommerce' ) || function_exists( 'WC' ),
				'storeAppEnabled'    => \DSA\Apps\Store_App_Service::enabled(),
				'isMultisite'      => is_multisite(),
			],
			'bricks'      => [
				'active'            => defined( 'BRICKS_VERSION' ) || class_exists( '\\Bricks\\Setup' ),
				'breakpoints'       => $this->calibration_breakpoints( is_array( $breakpoints ) ? $breakpoints : [] ),
				'globalClassNames'  => $this->calibration_names( is_array( $global_classes ) ? $global_classes : [] ),
				'globalVariableNames' => $this->calibration_names( is_array( $global_variables ) ? $global_variables : [] ),
				'themeStyleCount'   => is_array( $theme_styles ) ? count( $theme_styles ) : 0,
				'queryLoopTypes'    => array_values( array_unique( array_filter( array_map( static fn( $item ): string => sanitize_key( (string) ( is_array( $item ) ? ( $item['objectType'] ?? $item['name'] ?? '' ) : $item ) ), $this->bricks_query_loop_types() ) ) ) ),
				'dynamicTags'       => $this->calibration_dynamic_tags(),
				'elementManager'    => $this->calibration_element_manager( is_array( $element_manager ) ? $element_manager : [] ),
				'surfaceStyleControls' => \DSA\Bricks\Bricks_Integration::is_active_theme() ? \DSA\Bricks\Surface_Style_Controls::capabilities( true ) : [],
				'sourceRuntimeBridge' => \DSA\Bricks\Bricks_Integration::is_active_theme() ? [ 'version' => \DSA\Bricks\Source_Runtime_Bridge::VERSION, 'delivery' => 'cached' ] : null,
			],
		];
	}

	/**
	 * Element availability affects whether a valid native template can render at
	 * all. Export only names and states; never export roles or user permissions.
	 *
	 * @return array{disabled:string[]}
	 */
	private function calibration_element_manager( array $manager ): array {
		$disabled = [];
		foreach ( $manager as $name => $record ) {
			$name = sanitize_key( (string) $name );
			if ( '' !== $name && is_array( $record ) && 'disabled' === ( $record['status'] ?? '' ) ) {
				$disabled[] = $name;
			}
		}
		$disabled = array_values( array_unique( $disabled ) );
		sort( $disabled, SORT_STRING );
		return [ 'disabled' => array_slice( $disabled, 0, 1000 ) ];
	}

	private function calibration_names( array $records ): array {
		$names = [];
		foreach ( $records as $record ) {
			$name = is_array( $record ) ? (string) ( $record['name'] ?? '' ) : '';
			$name = sanitize_html_class( $name );
			if ( '' !== $name ) {
				$names[] = $name;
			}
		}

		$names = array_values( array_unique( $names ) );
		sort( $names, SORT_STRING );
		return array_slice( $names, 0, 5000 );
	}

	private function calibration_breakpoints( array $breakpoints ): array {
		$out = [];
		foreach ( $breakpoints as $breakpoint ) {
			if ( ! is_array( $breakpoint ) ) {
				continue;
			}
			$key   = sanitize_key( (string) ( $breakpoint['key'] ?? '' ) );
			$width = isset( $breakpoint['width'] ) ? absint( $breakpoint['width'] ) : 0;
			if ( '' === $key || $width < 240 || $width > 7680 ) {
				continue;
			}
			$out[] = [
				'key'          => $key,
				'label'        => sanitize_text_field( (string) ( $breakpoint['label'] ?? $key ) ),
				'width'        => $width,
				'base'         => ! empty( $breakpoint['base'] ),
				'widthBuilder' => isset( $breakpoint['widthBuilder'] ) ? absint( $breakpoint['widthBuilder'] ) : $width,
			];
		}

		return $out;
	}

	private function calibration_dynamic_tags(): array {
		$out = [];
		foreach ( array_merge( $this->bricks_dynamic_tags(), $this->kiwe_dynamic_tags() ) as $tag ) {
			$name = is_array( $tag ) ? (string) ( $tag['name'] ?? $tag['tag'] ?? '' ) : (string) $tag;
			$name = sanitize_text_field( $name );
			if ( '' !== $name ) {
				$out[] = $name;
			}
		}

		$out = array_values( array_unique( $out ) );
		sort( $out, SORT_STRING );
		return array_slice( $out, 0, 500 );
	}

	public function summary(): array {
		return [
			'id'          => 'site_graph',
			'label'       => __( 'Kiwe Site Graph', 'dsa' ),
			'available'   => true,
			'status'      => 'readonly',
			'description' => __( 'Admin-only context graph for AI design, Bricks binding, WordPress content inventory, WooCommerce terms, and Kiwe AppShell capabilities.', 'dsa' ),
			'schema'      => 'kiwe.site-graph.v1',
		];
	}

	private function connectors_summary(): array {
		return [
			'externalClients' => [
				'manifestSchema' => 'kiwe.external-client-manifest.v1',
				'connectionSchema' => 'kiwe.external-client-connection.v1',
				'vendorNeutral'  => true,
				'openapi'        => '/wp-json/dsa/v1/ai/openapi.json',
				'manifest'       => '/wp-json/dsa/v1/ai/client-manifest',
				'taskCapsule'    => [
					'prefix'         => 'kiwe_task_',
					'publicDataOnly' => true,
					'expiring'       => true,
					'mutation'       => 'forbidden',
				],
			],
			'siteGraphData' => [
				'schema'      => 'kiwe.site-graph.data.v1',
				'publicSafe'  => true,
				'readOnly'    => true,
				'restRoutes'  => [
					'/wp-json/dsa/v1/site-graph/data/schema',
					'/wp-json/dsa/v1/site-graph/data',
					'/wp-json/dsa/v1/ai/site-graph-data/schema',
					'/wp-json/dsa/v1/ai/site-graph-data',
				],
				'aiKeyScopes' => [ 'site_graph_data', 'all' ],
				'taskCapsuleScope' => 'site_graph_data',
				'useFor'      => [ 'headless page data', 'real product rails', 'real post rails', 'menus', 'terms', 'media', 'site identity' ],
			],
			'internalAI' => [
				'schema'      => 'kiwe.internal-ai.context.v1',
				'advisorSchema' => 'kiwe.internal-ai.advisor.v1',
				'enrichmentSchema' => 'kiwe.internal-ai.enrichment.v1',
				'readOnly'    => true,
				'restRoute'   => '/wp-json/dsa/v1/ai/internal-context',
				'restRoutes'  => [
					'/wp-json/dsa/v1/ai/internal-context',
					'/wp-json/dsa/v1/ai/advisor',
					'/wp-json/dsa/v1/ai/advisor/enrich',
				],
				'aiKeyScopes' => [ 'internal_ai', 'all' ],
				'useFor'      => [ 'Kiwe internal AI context', 'deterministic advisor findings', 'model-optional enrichment envelope', 'admin copilot preparation', 'MCP-style planning packet' ],
			],
			'companionAI' => [
				'schema'      => 'kiwe.companion-context.v1',
				'readOnly'    => true,
				'modelCall'   => false,
				'restRoutes'  => [
					'/wp-json/dsa/v1/ai/companion/status',
					'/wp-json/dsa/v1/ai/companion/context',
					'/wp-json/dsa/v1/ai/companion/ask',
					'/wp-json/dsa/v1/ai/companion/review-output',
				],
				'aiKeyScopes' => [ 'companion', 'all' ],
				'useFor'      => [ 'token-saving browser AI context', 'theme/page/combined handoff guidance', 'deterministic audit memory', 'avoid full repository reads' ],
			],
			'studioAI' => [
				'schema'      => 'kiwe.studio-ai.status.v1',
				'readOnly'    => true,
				'modelCall'   => 'optional-native-provider-only-when-enabled',
				'restRoutes'  => [
					'/wp-json/dsa/v1/ai/studio/status',
					'/wp-json/dsa/v1/ai/studio/start',
					'/wp-json/dsa/v1/ai/studio/draft',
					'/wp-json/dsa/v1/ai/studio/review',
				],
				'aiKeyScopes' => [ 'studio_ai', 'native_ai', 'all' ],
				'useFor'      => [ 'website/page generation workflow', 'DSA theme generation workflow', 'combined website plus AppShell workflow', 'native AI draft envelopes', 'browser AI plus Companion flow' ],
			],
			'bricksConversion' => [
				'schema'      => 'kiwe.bricks-conversion.v1',
				'validationSchema' => 'kiwe.bricks-conversion-validation.v1',
				'readOnly'    => true,
				'mutatesContent' => false,
				'restRoute'   => '/wp-json/dsa/v1/ai/validate-bricks-conversion',
				'aiKeyScopes' => [ 'validate_bricks_conversion', 'all' ],
				'useFor'      => [ 'HTML/CSS/JS to native Bricks My Templates upload JSON', 'optional embedded Kiwe fidelity metadata', 'Seam and Kiwe launcher preservation', 'dynamic tag and query-loop fidelity', 'responsive/grid fidelity including bento, Bricks controlKey:breakpoint overrides, and custom breakpoint keys', 'condition and interaction audit', 'pre-staging conversion gate' ],
			],
			'accessibility' => [
				'schema'      => 'kiwe.accessibility-plan.v1',
				'validationSchema' => 'kiwe.accessibility-validation.v1',
				'readOnly'    => true,
				'mutatesContent' => false,
				'restRoute'   => '/wp-json/dsa/v1/ai/validate-accessibility',
				'aiKeyScopes' => [ 'validate_accessibility', 'companion', 'all' ],
				'commands'    => [ '/accessibility', '/create /accessibility', '/audit /accessibility' ],
				'useFor'      => [ 'light/dark color token plan', 'literal and token-resolved foreground/background contrast failures', 'Bricks theme-style palette alignment', 'Kiwe native dark-mode toggle proof', 'critical text clipping and overflow risks', 'pre-staging accessibility gate; full font-size preference audit intentionally later' ],
			],
			'secureTrackBrief' => [
				'schema'      => 'kiwe.securetrack.ai-brief.v1',
				'readOnly'    => true,
				'redacted'    => true,
				'restRoute'   => '/wp-json/dsa/v1/ai/security-brief',
				'aiKeyScopes' => [ 'security_brief', 'all' ],
				'useFor'      => [ 'security posture explanation', 'triage', 'admin recommendations' ],
			],
			'wpAbilities' => [
				'available' => function_exists( 'wp_register_ability' ) && function_exists( 'wp_register_ability_category' ),
				'abilities' => [
					'dsa/get-site-graph',
					'dsa/get-site-graph-data-schema',
					'dsa/query-site-graph-data',
					'dsa/get-securetrack-brief',
					'dsa/get-internal-ai-context',
					'dsa/run-internal-ai-advisor',
					'dsa/enrich-internal-ai-advisor',
					'dsa/get-companion-context',
					'dsa/start-studio-project',
					'dsa/review-studio-output',
					'dsa/validate-bindings',
					'dsa/validate-bricks-conversion',
					'dsa/validate-accessibility',
					'dsa/prepare-apply-plan',
					'dsa/stage-apply-plan',
				],
			],
		];
	}

	private function site_summary(): array {
		return [
			'name'          => wp_strip_all_tags( (string) get_bloginfo( 'name' ) ),
			'description'   => wp_strip_all_tags( (string) get_bloginfo( 'description' ) ),
			'homeUrl'       => esc_url_raw( home_url( '/' ) ),
			'language'      => sanitize_text_field( (string) get_bloginfo( 'language' ) ),
			'timezone'      => sanitize_text_field( (string) wp_timezone_string() ),
			'wpVersion'     => sanitize_text_field( (string) get_bloginfo( 'version' ) ),
			'siteIcon'      => esc_url_raw( get_site_icon_url( 192 ) ?: '' ),
			'logo'          => esc_url_raw( Site_Identity_Service::logo_url() ),
			'logoInverse'   => esc_url_raw( Site_Identity_Service::logo_url( 'inverse' ) ),
			'publicContact' => [
				'phone' => Site_Identity_Service::store_phone(),
				'email' => Site_Identity_Service::store_email(),
			],
			'permalinkMode' => get_option( 'permalink_structure' ) ? 'pretty' : 'plain',
			'multisite'     => is_multisite(),
		];
	}

	private function design_context_summary(): array {
		$profiles = new Design_Context_Profile_Service();
		$enhancements = new Design_Context_Enhancement_Service( $profiles );
		$context = $enhancements->resolved_public_context( false );
		return [
			'schema' => 'kiwe.seam-design-context.v1',
			'complete' => ! empty( $context['complete'] ),
			'scores' => is_array( $context['scores'] ?? null ) ? $context['scores'] : [],
			'brandTone' => sanitize_key( (string) ( $context['brand']['tone'] ?? '' ) ),
			'brandColors' => is_array( $context['brand']['colors'] ?? null ) ? $context['brand']['colors'] : [],
			'socialProfileCount' => count( array_filter( is_array( $context['contact']['socialLinks'] ?? null ) ? $context['contact']['socialLinks'] : [] ) ),
			'plannedPageCount' => count( is_array( $context['contentPlan']['plannedPages'] ?? null ) ? $context['contentPlan']['plannedPages'] : [] ),
			'ownerContextHash' => $enhancements->owner_context_hash(),
			'enhancementStatus' => (string) ( $context['enhancement']['status'] ?? ( isset( $context['enhancement']['approvedAt'] ) ? 'approved' : 'none' ) ),
			'publicBusinessContextOnly' => true,
		];
	}

	private function wordpress_summary( int $sample_limit, bool $public_only = false ): array {
		$post_types = [];
		$objects    = get_post_types( [ 'public' => true ], 'objects' );

		foreach ( is_array( $objects ) ? $objects : [] as $name => $object ) {
			if ( ! \DSA\Apps\Store_App_Service::content_available( (string) $name ) || ! is_object( $object ) ) {
				continue;
			}

			$post_types[] = [
				'name'       => sanitize_key( (string) $name ),
				'label'      => sanitize_text_field( (string) ( $object->label ?? $name ) ),
				'restBase'   => sanitize_key( (string) ( $object->rest_base ?? $name ) ),
				'hasArchive' => ! empty( $object->has_archive ),
				'counts'     => $this->post_counts( (string) $name, $public_only ),
				'samples'    => $sample_limit ? $this->post_samples( (string) $name, $sample_limit ) : [],
			];
		}

		return [
			'postTypes'  => $post_types,
			'taxonomies' => $this->taxonomy_summary( $sample_limit ),
			'pages'      => $sample_limit ? $this->post_samples( 'page', $sample_limit ) : [],
			'menus'      => $this->menus_summary(),
		];
	}

	private function woocommerce_summary( int $sample_limit, bool $public_only = false ): array {
		$active = \DSA\Apps\Store_App_Service::enabled();
		if ( !$active ) return [ 'active'=>false, 'nativeActive'=>function_exists( 'WC' ), 'storeAppEnabled'=>false, 'currency'=>'', 'currencySymbol'=>'', 'productTypes'=>[], 'pages'=>[], 'productCounts'=>[], 'productCategories'=>[], 'productTags'=>[], 'merchandising'=>[] ];
		$pages  = [];
		$commerce = $this->settings->get( 'commerce', [] );
		$commerce = is_array( $commerce ) ? $commerce : [];
		$bestseller_slug = sanitize_title( (string) ( $commerce['bestseller_parent_slug'] ?? 'bestseller' ) );

		foreach (
			[
				'shop'     => 'woocommerce_shop_page_id',
				'cart'     => 'woocommerce_cart_page_id',
				'checkout' => 'woocommerce_checkout_page_id',
				'account'  => 'woocommerce_myaccount_page_id',
			] as $key => $option
		) {
			$page_id       = absint( get_option( $option, 0 ) );
			$pages[ $key ] = [
				'id'    => $page_id,
				'title' => $page_id ? sanitize_text_field( get_the_title( $page_id ) ) : '',
				'url'   => $page_id ? esc_url_raw( get_permalink( $page_id ) ) : '',
			];
		}

		return [
			'active'            => $active,
			'currency'          => function_exists( 'get_woocommerce_currency' ) ? sanitize_text_field( (string) get_woocommerce_currency() ) : '',
			'currencySymbol'    => function_exists( 'get_woocommerce_currency_symbol' ) ? wp_strip_all_tags( (string) get_woocommerce_currency_symbol() ) : '',
			'productTypes'      => function_exists( 'wc_get_product_types' ) ? array_map( 'sanitize_text_field', (array) wc_get_product_types() ) : [],
			'pages'             => $pages,
			'productCounts'     => $this->post_counts( 'product', $public_only ),
			'productCategories' => taxonomy_exists( 'product_cat' ) && $sample_limit ? $this->terms_for_taxonomy( 'product_cat', $sample_limit * 2 ) : [],
			'productTags'       => taxonomy_exists( 'product_tag' ) && $sample_limit ? $this->terms_for_taxonomy( 'product_tag', $sample_limit ) : [],
			'merchandising'     => [
				'kiweLinkedOffersAvailable' => true,
				'kiweDiscountsEnabled' => ! empty( $commerce['cart_upsell_discounts_enabled'] ),
				'bestsellerEnabled' => ! empty( $commerce['bestseller_enabled'] ),
				'bestsellerParentSlug' => $bestseller_slug,
				'bestsellerTaxonomy' => 'product_cat',
				'woocommerceOwnsPricing' => true,
			],
			'store'             => $public_only ? [
				'publicContact' => [ 'phone' => Site_Identity_Service::store_phone(), 'email' => Site_Identity_Service::store_email() ],
				'operationalAddressRedacted' => true,
			] : [
				'address1'          => sanitize_text_field( (string) get_option( 'woocommerce_store_address', '' ) ),
				'address2'          => sanitize_text_field( (string) get_option( 'woocommerce_store_address_2', '' ) ),
				'city'              => sanitize_text_field( (string) get_option( 'woocommerce_store_city', '' ) ),
				'postcode'          => sanitize_text_field( (string) get_option( 'woocommerce_store_postcode', '' ) ),
				'defaultCountryRaw' => sanitize_text_field( (string) get_option( 'woocommerce_default_country', '' ) ),
			],
		];
	}

	private function bricks_summary(): array {
		$active        = defined( 'BRICKS_VERSION' ) || class_exists( '\Bricks\Helpers' ) || class_exists( '\Bricks\Setup' );
		$bricks_config = $this->settings->get( 'bricks', [] );
		$bricks_config = is_array( $bricks_config ) ? $bricks_config : [];
		$conversion    = ( new Bricks_Html_Css_Converter_Service() )->available();

		return [
			'active'          => $active,
			'version'         => defined( 'BRICKS_VERSION' ) ? sanitize_text_field( (string) BRICKS_VERSION ) : '',
			'kiweVerifiedFor' => sanitize_text_field( (string) ( $bricks_config['verified_version'] ?? '' ) ),
			'abilities'       => [
				'wpAbilitiesApiPresent' => function_exists( 'wp_register_ability' ),
				'bricksAbilityManager'  => class_exists( '\Bricks\Abilities\Manager' ),
				'mcpLikelyAvailable'    => class_exists( '\Bricks\Abilities\Manager' ) && function_exists( 'wp_register_ability' ),
			],
			'queryLoopTypes'  => $this->bricks_query_loop_types(),
			'dynamicTags'     => $this->bricks_dynamic_tags(),
			'kiweDynamicTags' => $this->kiwe_dynamic_tags(),
			'conversion'      => [
				'htmlCssToBricksAvailable' => ! empty( $conversion['native'] ) || ! empty( $conversion['fallback'] ),
				'bricksNativeAvailable'    => ! empty( $conversion['native'] ),
				'kiweFallbackAvailable'     => ! empty( $conversion['fallback'] ),
				'preferredConverter'        => (string) ( $conversion['preferred'] ?? 'kiwe-fallback' ),
				'preferredWorkflow'         => 'Use Kiwe staging operation bricks.page.from-html or bricks.template.from-html; Kiwe uses Bricks native conversion when present and otherwise preserves Seam HTML/CSS through its fallback converter.',
			],
		];
	}

	private function binding_targets(): array {
		return [
			'bricksDynamicData' => [
				'authority' => 'bricks',
				'useFor'    => [ 'post title', 'post URL', 'featured image', 'excerpt', 'date', 'author', 'terms', 'Woo product fields', 'Kiwe dynamic tags' ],
				'rule'      => 'Use site graph tags or Bricks list-dynamic-data-tags output; do not guess unavailable tags.',
			],
			'bricksQueryLoops'  => [
				'authority' => 'bricks',
				'useFor'    => [ 'post rails', 'product rails', 'category/term rails', 'bestsellers', 'archives', 'filtered listings' ],
				'rule'      => 'Use real taxonomy term IDs from the site graph. Bricks taxonomy filters use taxonomy::term_id values.',
			],
			'kiweAppShell'      => [
				'authority' => 'kiwe',
				'useFor'    => [ 'dock launchers', 'Search screen', 'Menu context', 'Saved', 'Cart', 'Checkout', 'Profile', 'AI', 'notifications', 'Links', 'contextual native comments and product reviews' ],
				'rule'      => 'Page/header controls should use canonical Kiwe launchers such as data-dsa-open-module. Do not recreate AppShell runtime.',
			],
			'seamContext'       => [
				'authority' => 'kiwe-seam',
				'useFor'    => [ 'semantic sections', 'rails', 'cards', 'article/story/content meaning', 'menu context candidates' ],
				'rule'      => 'Seam attributes describe meaning without starter visuals. Site CSS and Bricks styles own appearance.',
			],
		];
	}

	private function post_counts( string $post_type, bool $public_only = false ): array {
		if ( ! post_type_exists( $post_type ) ) {
			return [];
		}

		$counts = wp_count_posts( $post_type );
		if ( $public_only ) {
			return [ 'publish' => max( 0, (int) ( $counts->publish ?? 0 ) ) ];
		}
		$out    = [];

		foreach ( get_object_vars( $counts ) as $status => $count ) {
			$out[ sanitize_key( (string) $status ) ] = max( 0, (int) $count );
		}

		return $out;
	}

	private function post_samples( string $post_type, int $limit ): array {
		if ( ! post_type_exists( $post_type ) ) {
			return [];
		}

		$ids = get_posts(
			[
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'posts_per_page'         => max( 1, min( self::MAX_SAMPLE_LIMIT, $limit ) ),
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$samples = [];

		foreach ( is_array( $ids ) ? $ids : [] as $id ) {
			$post = get_post( $id );
			if ( ! $post ) {
				continue;
			}

			$samples[] = [
				'id'    => absint( $id ),
				'title' => sanitize_text_field( get_the_title( $id ) ),
				'slug'  => sanitize_title( $post->post_name ),
				'url'   => esc_url_raw( get_permalink( $id ) ),
			];
		}

		return $samples;
	}

	private function taxonomy_summary( int $sample_limit ): array {
		$taxonomies = [];
		$objects    = get_taxonomies( [ 'public' => true ], 'objects' );

		foreach ( is_array( $objects ) ? $objects : [] as $name => $object ) {
			if ( ! \DSA\Apps\Store_App_Service::taxonomy_available( (string) $name ) || ! is_object( $object ) ) {
				continue;
			}

			$taxonomies[] = [
				'name'       => sanitize_key( (string) $name ),
				'label'      => sanitize_text_field( (string) ( $object->label ?? $name ) ),
				'objectType' => array_values( array_map( 'sanitize_key', (array) ( $object->object_type ?? [] ) ) ),
				'terms'      => $sample_limit ? $this->terms_for_taxonomy( (string) $name, $sample_limit ) : [],
			];
		}

		return $taxonomies;
	}

	private function custom_content_summary( int $sample_limit, bool $public_only = false ): array {
		return [
			'postTypes'    => $this->custom_post_types( $sample_limit, $public_only ),
			'taxonomies'   => $this->custom_taxonomies( $sample_limit, $public_only ),
			'customFields' => $this->custom_field_summary( $sample_limit, $public_only ),
			'guardrails'   => [
				'valuesRedacted'      => true,
				'secretKeysExcluded'  => true,
				'bricksMetaSeparated' => true,
				'publicDataOnly'      => $public_only,
				'useFor'              => 'AI dynamic binding and Bricks query-loop planning without exposing private field values.',
			],
		];
	}

	private function custom_post_types( int $sample_limit, bool $public_only = false ): array {
		$out     = [];
		$query   = [ '_builtin' => false ];
		if ( $public_only ) {
			$query['public'] = true;
		}
		$objects = get_post_types( $query, 'objects' );
		foreach ( is_array( $objects ) ? $objects : [] as $name => $object ) {
			if ( ! \DSA\Apps\Store_App_Service::content_available( (string) $name ) || ! is_object( $object ) ) {
				continue;
			}
			$out[] = [
				'name'       => sanitize_key( (string) $name ),
				'label'      => sanitize_text_field( (string) ( $object->label ?? $name ) ),
				'public'     => ! empty( $object->public ),
				'showUi'     => ! empty( $object->show_ui ),
				'showInRest' => ! empty( $object->show_in_rest ),
				'restBase'   => sanitize_key( (string) ( $object->rest_base ?? $name ) ),
				'taxonomies' => array_values( array_map( 'sanitize_key', get_object_taxonomies( (string) $name ) ) ),
				'counts'     => $this->post_counts( (string) $name, $public_only ),
				'samples'    => $sample_limit ? $this->post_samples( (string) $name, min( $sample_limit, 8 ) ) : [],
			];
		}

		return $out;
	}

	private function custom_taxonomies( int $sample_limit, bool $public_only = false ): array {
		$out     = [];
		$query   = [ '_builtin' => false ];
		if ( $public_only ) {
			$query['public'] = true;
		}
		$objects = get_taxonomies( $query, 'objects' );
		foreach ( is_array( $objects ) ? $objects : [] as $name => $object ) {
			if ( ! \DSA\Apps\Store_App_Service::taxonomy_available( (string) $name ) || ! is_object( $object ) ) {
				continue;
			}
			$out[] = [
				'name'       => sanitize_key( (string) $name ),
				'label'      => sanitize_text_field( (string) ( $object->label ?? $name ) ),
				'public'     => ! empty( $object->public ),
				'showUi'     => ! empty( $object->show_ui ),
				'showInRest' => ! empty( $object->show_in_rest ),
				'objectType' => array_values( array_map( 'sanitize_key', (array) ( $object->object_type ?? [] ) ) ),
				'terms'      => $sample_limit ? $this->terms_for_taxonomy( (string) $name, min( $sample_limit, 16 ) ) : [],
			];
		}

		return $out;
	}

	private function custom_field_summary( int $sample_limit, bool $public_only = false ): array {
		$post_types = get_post_types( $public_only ? [ 'public' => true ] : [], 'names' );
		$registered = [];
		foreach ( is_array( $post_types ) ? $post_types : [] as $post_type ) {
			if ( ! \DSA\Apps\Store_App_Service::content_available( (string) $post_type ) ) continue;
			$keys = function_exists( 'get_registered_meta_keys' ) ? get_registered_meta_keys( 'post', (string) $post_type ) : [];
			foreach ( is_array( $keys ) ? $keys : [] as $key => $schema ) {
				if ( $this->is_secretish_key( (string) $key ) ) {
					continue;
				}
				if ( $public_only && ( str_starts_with( (string) $key, '_' ) || empty( $schema['show_in_rest'] ) ) ) {
					continue;
				}
				$registered[] = [
					'postType'   => sanitize_key( (string) $post_type ),
					'key'        => sanitize_text_field( (string) $key ),
					'type'       => sanitize_key( (string) ( $schema['type'] ?? '' ) ),
					'single'     => ! empty( $schema['single'] ),
					'showInRest' => ! empty( $schema['show_in_rest'] ),
					'protected'  => str_starts_with( (string) $key, '_' ),
				];
			}
		}

		return [
			'registered' => array_slice( $registered, 0, 160 ),
			'observed'   => $this->observed_custom_fields( $sample_limit, $public_only ),
		];
	}

	private function observed_custom_fields( int $sample_limit, bool $public_only = false ): array {
		$out = [];
		$post_types = get_post_types( [ 'public' => true ], 'names' );
		foreach ( is_array( $post_types ) ? $post_types : [] as $post_type ) {
			if ( !\DSA\Apps\Store_App_Service::content_available( (string) $post_type ) ) continue;
			$ids = get_posts(
				[
					'post_type'              => (string) $post_type,
					'post_status'            => $public_only ? 'publish' : [ 'publish', 'draft', 'private' ],
					'posts_per_page'         => max( 1, min( 8, $sample_limit ) ),
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => true,
					'update_post_term_cache' => false,
				]
			);
			foreach ( is_array( $ids ) ? $ids : [] as $id ) {
				$meta = get_post_meta( absint( $id ) );
				foreach ( is_array( $meta ) ? $meta : [] as $key => $values ) {
					$key = (string) $key;
					if ( $this->is_secretish_key( $key ) ) {
						continue;
					}
					if ( $public_only && str_starts_with( $key, '_' ) ) {
						continue;
					}
					$bucket = sanitize_key( (string) $post_type ) . '|' . $key;
					if ( ! isset( $out[ $bucket ] ) ) {
						$out[ $bucket ] = [
							'postType'   => sanitize_key( (string) $post_type ),
							'key'        => sanitize_text_field( $key ),
							'protected'  => str_starts_with( $key, '_' ),
							'bricksMeta' => str_starts_with( $key, '_bricks' ),
							'occurrences' => 0,
							'valueTypes' => [],
						];
					}
					$out[ $bucket ]['occurrences']++;
					foreach ( is_array( $values ) ? $values : [] as $value ) {
						$type = $this->meta_value_type( $value );
						$out[ $bucket ]['valueTypes'][ $type ] = true;
					}
				}
			}
		}

		$out = array_values(
			array_map(
				static function ( array $field ): array {
					$field['valueTypes'] = array_keys( $field['valueTypes'] );
					return $field;
				},
				$out
			)
		);
		usort( $out, static fn( array $a, array $b ): int => ( $b['occurrences'] ?? 0 ) <=> ( $a['occurrences'] ?? 0 ) );

		return array_slice( $out, 0, 220 );
	}

	private function meta_value_type( mixed $value ): string {
		if ( is_serialized( $value ) ) {
			return 'serialized';
		}
		$decoded = is_string( $value ) ? json_decode( $value, true ) : null;
		if ( is_array( $decoded ) ) {
			return 'json';
		}
		if ( is_numeric( $value ) ) {
			return 'number';
		}
		if ( is_string( $value ) && preg_match( '/^https?:\\/\\//i', $value ) ) {
			return 'url';
		}

		return is_scalar( $value ) ? 'scalar' : gettype( $value );
	}

	private function is_secretish_key( string $key ): bool {
		if ( '' === $key ) {
			return true;
		}
		if ( preg_match( '/password|secret|token|nonce|session|cookie|license|consumer|private|payment|stripe|paypal|key/i', $key ) ) {
			return true;
		}

		return false;
	}

	private function terms_for_taxonomy( string $taxonomy, int $limit ): array {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			return [];
		}

		$terms = get_terms(
			[
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'number'     => max( 1, min( self::MAX_SAMPLE_LIMIT * 2, $limit ) ),
				'orderby'    => 'count',
				'order'      => 'DESC',
			]
		);

		if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
			return [];
		}

		return array_values(
			array_map(
				static function ( $term ): array {
					return [
						'id'    => absint( $term->term_id ?? 0 ),
						'name'  => sanitize_text_field( (string) ( $term->name ?? '' ) ),
						'slug'  => sanitize_title( (string) ( $term->slug ?? '' ) ),
						'count' => max( 0, (int) ( $term->count ?? 0 ) ),
					];
				},
				$terms
			)
		);
	}

	private function menus_summary(): array {
		$locations = get_nav_menu_locations();
		$menus     = [];

		foreach ( wp_get_nav_menus() as $menu ) {
			$term_id = absint( $menu->term_id ?? 0 );
			if ( ! $term_id ) {
				continue;
			}

			$menus[] = [
				'id'        => $term_id,
				'name'      => sanitize_text_field( (string) ( $menu->name ?? '' ) ),
				'slug'      => sanitize_title( (string) ( $menu->slug ?? '' ) ),
				'locations' => array_values(
					array_keys(
						array_filter(
							is_array( $locations ) ? $locations : [],
							static fn( $value ): bool => absint( $value ) === $term_id
						)
					)
				),
			];
		}

		return $menus;
	}

	private function bricks_query_loop_types(): array {
		if ( ! class_exists( '\Bricks\Setup' ) || ! method_exists( '\Bricks\Setup', 'get_control_options' ) ) {
			return [];
		}

		try {
			$options = \Bricks\Setup::get_control_options();
		} catch ( \Throwable $error ) {
			return [
				[
					'error' => 'unavailable',
					'message' => sanitize_text_field( $error->getMessage() ),
				],
			];
		}

		$query_types = isset( $options['queryTypes'] ) && is_array( $options['queryTypes'] ) ? $options['queryTypes'] : [];
		$out         = [];

		foreach ( $query_types as $key => $value ) {
			$out[] = [
				'objectType' => sanitize_key( is_string( $key ) ? $key : ( is_string( $value ) ? $value : (string) ( $value['objectType'] ?? '' ) ) ),
				'label'      => sanitize_text_field( is_string( $value ) ? $value : (string) ( $value['label'] ?? $value['name'] ?? $key ) ),
			];
		}

		return array_values(
			array_filter(
				$out,
				static fn( array $item ): bool => '' !== $item['objectType']
			)
		);
	}

	/** Resolve exact authoring bindings in the installed registry, beyond the overview sample. */
	public function authoring_dynamic_tags( array $names ): array {
		return $this->bricks_dynamic_tags( array_fill_keys( $names, true ) );
	}

	private function bricks_dynamic_tags( ?array $selected = null ): array {
		if ( ! class_exists( '\Bricks\Integrations\Dynamic_Data\Providers' ) || ! method_exists( '\Bricks\Integrations\Dynamic_Data\Providers', 'get_dynamic_tags_list' ) ) {
			return [];
		}

		try {
			$tags = \Bricks\Integrations\Dynamic_Data\Providers::get_dynamic_tags_list();
		} catch ( \Throwable $error ) {
			return [
				[
					'error' => 'unavailable',
					'message' => sanitize_text_field( $error->getMessage() ),
				],
			];
		}

		$out = [];
		foreach ( is_array( $tags ) ? $tags : [] as $tag ) {
			if ( ! is_array( $tag ) ) {
				continue;
			}

			$name = sanitize_text_field( (string) ( $tag['name'] ?? $tag['tag'] ?? '' ) );
			if ( '' === $name || ( null !== $selected && ! isset( $selected[ $name ] ) ) ) {
				continue;
			}

			$out[] = [
				'name'  => $name,
				'label' => sanitize_text_field( (string) ( $tag['label'] ?? $name ) ),
				'group' => sanitize_text_field( (string) ( $tag['group'] ?? '' ) ),
			];

			if ( null === $selected && count( $out ) >= 160 ) {
				break;
			}
		}

		return $out;
	}

	private function kiwe_dynamic_tags(): array {
		return array_map( static fn( string $name ): string => '{' . $name . '}', array_keys( \DSA\Bricks\Bricks_Integration::base_dynamic_tag_definitions() ) );
	}

	private function safe_setting_fragment( array $settings, array $allow ): array {
		$out = [];

		foreach ( $allow as $key ) {
			if ( array_key_exists( $key, $settings ) ) {
				$out[ $key ] = $settings[ $key ];
			}
		}

		return $out;
	}
}
