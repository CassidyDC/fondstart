<?php
/**
 * Add theme favicons to site head
 *
 * @package CassidyDC\Fondstart\Functions
 * @version 1.0.0
 */

declare( strict_types = 1 );
namespace CassidyDC\Fondstart;

/**
 * Add favicons to HTML head
 */
if ( ! function_exists( __NAMESPACE__ . '\\add_favicons_to_head' ) ) :
	/**
	 * Add favicons to HTML head
	 *
	 * @since 1.0.0
	 */
	function add_favicons_to_head(): void {
		$directory = 'assets/images/favicons/';
		$icons     = [
			'favicon.ico'           => [
				'rel'   => 'icon',
				'sizes' => 'any',
			],
			'favicon-16x16.png'     => [
				'rel'   => 'icon',
				'type'  => 'image/png',
				'sizes' => '16x16',
			],
			'favicon-32x32.png'     => [
				'rel'   => 'icon',
				'type'  => 'image/png',
				'sizes' => '32x32',
			],
			'apple-icon.png'        => [ 'rel' => 'apple-touch-icon' ],
			'manifest.json'         => [ 'rel' => 'manifest' ],
			'safari-pinned-tab.svg' => [
				'rel'   => 'mask-icon',
				'color' => '#c82c32',
			],
		];

		foreach ( $icons as $filename => $attributes ) {
			$file = $directory . $filename;
			if ( ! is_file( get_theme_file_path( $file ) ) ) {
				continue;
			}

			echo '<link';
			foreach ( $attributes as $name => $value ) {
				printf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
			}
			printf( ' href="%s">', esc_url( get_theme_file_uri( $file ) ) );
		}

		printf( '<meta name="msapplication-TileColor" content="#c82c32">' );
		printf( '<meta name="theme-color" content="#ffffff">' );
	}

endif;

add_action( 'wp_head', __NAMESPACE__ . '\\add_favicons_to_head' );
