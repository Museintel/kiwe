<?php
namespace DSA\MCP;

use DSA\Onboarding\Context_Selection_Service;

if ( ! defined( 'ABSPATH' ) ) exit;

/** Public media with the reason each image belongs in the designer's brief. */
final class Authoring_Media {
	public static function collect( array $context ): array {
		$assets = [];
		// Apply the native visibility predicate in the query, before paging.
		$page = 1;
		do {
			$query = new \WP_Query( [
				'post_type' => 'attachment', 'post_status' => 'inherit', 'fields' => 'ids',
				'meta_key' => Context_Selection_Service::MEDIA_META, 'meta_value' => '1',
				'kiwe_media_visibility' => 'public', 'posts_per_page' => 100, 'paged' => $page++,
				'orderby' => 'ID', 'order' => 'ASC', 'no_found_rows' => true,
			] );
			foreach ( $query->posts as $id ) {
				if ( ! Context_Selection_Service::public_media( get_post( $id ) ) ) continue;
				$assets[ 'media-' . $id ] = [
					'id' => (int) $id, 'url' => (string) wp_get_attachment_url( $id ),
					'label' => html_entity_decode( wp_strip_all_tags( get_the_title( $id ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
					'alt' => wp_strip_all_tags( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
					'mime' => (string) get_post_mime_type( $id ), 'source' => 'owner-selection',
				];
			}
			// Oversized stores require a page-scoped selection, never a silently truncated brief.
			if ( count( $assets ) > 6000 ) throw new \RuntimeException( 'The marked media inventory exceeds the design export budget.' );
		} while ( count( $query->posts ) === 100 );

		$front = (int) get_option( 'page_on_front' );
		if ( 'page' === get_option( 'show_on_front' ) && Context_Selection_Service::public_post( get_post( $front ) ) ) {
			$uploads = trailingslashit( wp_upload_dir( null, false )['baseurl'] );
			$nodes = get_post_meta( $front, '_bricks_page_content_2', true );
			$nodes = is_array( $nodes ) ? array_column( $nodes, null, 'id' ) : [];
			foreach ( $nodes as $node ) {
				if ( ( $node['name'] ?? '' ) !== 'image' ) continue;
				$label = sanitize_text_field( $node['label'] ?? '' );
				$ancestor = $node;
				$seen = [];
				while ( $ancestor ) {
					if ( isset( $seen[ $ancestor['id'] ] ) || ! empty( $ancestor['settings']['_conditions'] ) || 'none' === ( $ancestor['settings']['_display'] ?? '' ) ) continue 2;
					$seen[ $ancestor['id'] ] = true;
					$label = $label ?: sanitize_text_field( $ancestor['label'] ?? '' );
					$ancestor = $nodes[ $ancestor['parent'] ?? '' ] ?? null;
				}
				$settings = $node['settings']['image'] ?? [];
				$url = esc_url_raw( (string) ( $settings['url'] ?? '' ), [ 'https' ] );
				$id = absint( $settings['id'] ?? 0 );
				if ( $id && ! Context_Selection_Service::public_media( get_post( $id ) ) ) continue;
				if ( $id ) $url = (string) wp_get_attachment_url( $id );
				if ( ! $url || ! str_starts_with( $url, $uploads ) ) continue;
				$key = 'home-' . sanitize_key( (string) ( $node['id'] ?? '' ) );
				if ( 'home-' === $key ) continue;
				$assets[ $key ] = [
					'url' => $url, 'label' => $label, 'alt' => sanitize_text_field( $node['settings']['altText'] ?? '' ),
					'source' => 'published-home', 'mime' => 'image/*',
					'role' => preg_match( '/mascot|character/i', $label ) ? 'mascot' : 'image',
				];
			}
		}
		$identity = $context['identity'] ?? [];
		$identity['founder'] = $context['about']['founder']['image'] ?? '';
		foreach ( [ 'logo', 'logoInverse', 'siteIcon', 'squareLogo', 'roundLogo', 'founder' ] as $role ) {
			if ( empty( $identity[ $role ] ) ) continue;
			$assets[ 'identity-' . $role ] = [
				'url' => esc_url_raw( $identity[ $role ], [ 'https' ] ), 'role' => $role,
				'label' => $role, 'mime' => 'image/*', 'source' => 'design-context',
			];
		}
		return $assets;
	}
}
