<?php
namespace DSA\MCP;

use DSA\Onboarding\Context_Selection_Service as Selection;
use DSA\Site\Site_Identity_Service as Identity;

if ( ! defined( 'ABSPATH' ) ) exit;

final class Brand_Palette_Evidence {
	public static function read( array $args ): array {
		$ids = [ 'logo'=>Identity::attachment_id() ];
		$packaging_id = $args['packagingId'] ?? 0;
		if ( $packaging_id && Selection::selected( 'media', $packaging_id ) ) $ids['packaging'] = $packaging_id;
		$samples = [];
		foreach ( $ids as $role=>$id ) {
			if ( ! $id || ! Selection::public_media( get_post( $id ) ) ) continue;
			$swatches = self::sample( $id );
			if ( $swatches ) $samples[] = [ 'role'=>$role, 'id'=>$id, 'swatches'=>$swatches ];
		}
		return [ 'resultJson'=>Authoring_Service::json( [
			'schema'=>'kiwe.brand-palette.v1', 'website'=>Urls::issuer(), 'samples'=>$samples,
		] ) ];
	}

	private static function sample( int $id ): array {
		if ( ! function_exists( 'imagecreatefromstring' ) ) return [];
		$root = realpath( wp_get_upload_dir()['basedir'] );
		$attachment = get_attached_file( $id, true );
		$file = is_string( $attachment ) ? realpath( $attachment ) : false;
		if ( ! $root || ! $file || ! str_starts_with( $file, $root . DIRECTORY_SEPARATOR ) || ! is_file( $file ) ) return [];
		$length = filesize( $file );
		if ( ! $length || $length > 6_000_000 ) return [];
		$bytes = @file_get_contents( $file, false, null, 0, 6_000_001 );
		if ( ! is_string( $bytes ) || strlen( $bytes ) !== $length ) return [];
		$size = @getimagesizefromstring( $bytes );
		if ( ! $size || $size[0] * $size[1] > 4_000_000 ||
			! in_array( $size[2], [ IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF ], true ) ) return [];
		$image = @imagecreatefromstring( $bytes );
		if ( ! $image ) return [];

		[ $width, $height ] = $size;
		$step_x = max( 1, (int) ceil( $width / 40 ) );
		$step_y = max( 1, (int) ceil( $height / 40 ) );
		$buckets = [];
		for ( $y = intdiv( $step_y, 2 ); $y < $height; $y += $step_y ) {
			for ( $x = intdiv( $step_x, 2 ); $x < $width; $x += $step_x ) {
				$pixel = imagecolorsforindex( $image, imagecolorat( $image, $x, $y ) );
				if ( $pixel['alpha'] > 40 ) continue;
				$rgb = [ $pixel['red'], $pixel['green'], $pixel['blue'] ];
				$key = implode( ',', array_map( static fn( $channel )=>intdiv( $channel, 32 ), $rgb ) );
				$buckets[$key] ??= [ 'pixels'=>0, 'rgb'=>$rgb ];
				++$buckets[$key]['pixels'];
			}
		}
		$hues = array_filter( $buckets, static fn( $entry )=>max( $entry['rgb'] ) - min( $entry['rgb'] ) >= 36 );
		$buckets = $hues ?: $buckets;
		uasort( $buckets, static fn( $a, $b )=>$b['pixels'] <=> $a['pixels'] );
		$distinct = [];
		foreach ( $buckets as $entry ) {
			$rgb = $entry['rgb'];
			if ( array_filter( $distinct, static fn( $other )=>max( abs( $other[0] - $rgb[0] ), abs( $other[1] - $rgb[1] ), abs( $other[2] - $rgb[2] ) ) < 55 ) ) continue;
			$distinct[] = $rgb;
			if ( count( $distinct ) === 4 ) break;
		}
		return array_map( static fn( $rgb )=>sprintf( '#%02x%02x%02x', ...$rgb ), $distinct );
	}
}
