<?php
/**
 * Theme setup, assets, and block registration.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function hanshvee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'hanshvee_setup' );

/**
 * Enqueue the front-end stylesheet.
 *
 * Block themes do not load style.css on their own.
 */
function hanshvee_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'hanshvee-portfolio',
		get_stylesheet_uri(),
		array(),
		$version
	);

	wp_enqueue_script(
		'hanshvee-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hanshvee_enqueue_assets' );

/**
 * Apply a saved theme choice before the page paints.
 */
function hanshvee_theme_boot() {
	?>
	<script>
	(function () {
		try {
			var stored = localStorage.getItem('hanshvee-theme');
			if (stored === 'light' || stored === 'dark') {
				document.documentElement.setAttribute('data-theme', stored);
			}
		} catch (e) {}
	}());
	</script>
	<?php
}
add_action( 'wp_head', 'hanshvee_theme_boot', 0 );

/**
 * Register dynamic blocks that ship with the theme.
 */
function hanshvee_register_blocks() {
	$blocks = array(
		'site-header',
		'site-footer',
		'project-cards',
		'project-meta',
	);

	foreach ( $blocks as $block ) {
		register_block_type( get_template_directory() . '/blocks/' . $block );
	}
}
add_action( 'init', 'hanshvee_register_blocks' );

/**
 * Fill asset placeholders inside trusted theme HTML blocks.
 *
 * {{theme_uri}} becomes the theme directory URL. assets/profile.jpg is used
 * when that file exists. Otherwise the image tag is removed and the HP
 * fallback stays in the markup.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Block data.
 * @return string
 */
function hanshvee_prepare_html_block( $content, $block ) {
	if ( ! is_string( $content ) || empty( $block['blockName'] ) || 'core/html' !== $block['blockName'] ) {
		return $content;
	}

	if ( false !== strpos( $content, '{{theme_uri}}' ) ) {
		$content = str_replace( '{{theme_uri}}', esc_url( get_template_directory_uri() ), $content );
	}

	if ( false !== strpos( $content, '{{icon:' ) ) {
		$with_icons = preg_replace_callback(
			'/\{\{icon:([a-z0-9-]+)\}\}/',
			static function ( $matches ) {
				return hanshvee_icon( $matches[1] );
			},
			$content
		);

		if ( is_string( $with_icons ) ) {
			$content = $with_icons;
		}
	}

	if ( false === strpos( $content, 'data-optional="profile"' ) ) {
		return $content;
	}

	$photo = hanshvee_find_asset( array( 'profile.jpg' ) );

	if ( $photo ) {
		$with_src = preg_replace_callback(
			'/<img\b[^>]*data-optional="profile"[^>]*>/',
			static function ( $matches ) use ( $photo ) {
				$tag      = $matches[0];
				$priority = false !== strpos( $tag, 'data-priority="high"' );
				$tag      = str_replace( 'data-optional="profile"', 'src="' . esc_url( $photo ) . '"', $tag );

				if ( $priority ) {
					return str_replace( 'data-priority="high"', 'fetchpriority="high" loading="eager"', $tag );
				}

				return preg_replace( '/<img\b/', '<img loading="lazy" decoding="async"', $tag, 1 );
			},
			$content
		);

		if ( is_string( $with_src ) ) {
			$content = $with_src;
		}

		$without_fallback = preg_replace( '/<span\b[^>]*data-optional-fallback="profile"[^>]*>HP<\/span>/', '', $content );

		return is_string( $without_fallback ) ? $without_fallback : $content;
	}

	$stripped = preg_replace( '/<img\b[^>]*data-optional="profile"[^>]*>/', '', $content );

	return is_string( $stripped ) ? $stripped : $content;
}
add_filter( 'render_block', 'hanshvee_prepare_html_block', 10, 2 );
