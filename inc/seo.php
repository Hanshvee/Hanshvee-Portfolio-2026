<?php
/**
 * Description and social preview tags.
 *
 * Skipped when an SEO plugin is already printing its own tags.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default description for the home page and other non-project screens.
 *
 * @return string
 */
function hanshvee_default_description() {
	return 'Software developer and graduate computer science student at CSULB. Projects include EcoWatt AI, an LLM semantic cache, and a distributed API rate limiter.';
}

/**
 * Description for the current view.
 *
 * @return string
 */
function hanshvee_meta_description() {
	if ( is_singular( 'project' ) ) {
		$summary = trim( wp_strip_all_tags( (string) get_post_meta( get_the_ID(), 'hanshvee_summary', true ) ) );
		if ( '' !== $summary ) {
			return wp_html_excerpt( $summary, 155, '…' );
		}
	}

	return hanshvee_default_description();
}

/**
 * Title used in link previews.
 *
 * @return string
 */
function hanshvee_social_title() {
	if ( is_singular( 'project' ) ) {
		return get_the_title() . ' | Hanshvee Patil';
	}

	return 'Hanshvee Aditya Patil | Software Developer';
}

/**
 * Keep the browser title stable on a fresh WordPress site.
 *
 * @param array $parts Document title parts.
 * @return array
 */
function hanshvee_document_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = 'Hanshvee Aditya Patil';
		$parts['tagline'] = 'Software Developer';
		unset( $parts['site'] );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'hanshvee_document_title_parts' );

/**
 * Print the description and Open Graph tags.
 */
function hanshvee_print_social_meta() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$description = hanshvee_meta_description();
	$title       = hanshvee_social_title();
	$url         = is_singular() ? get_permalink() : home_url( '/' );
	$image       = hanshvee_find_asset(
		array(
			'og-image.png',
			'og-image.jpg',
			'og-image.jpeg',
			'og-image.webp',
		)
	);

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( str_replace( '-', '_', get_locale() ) ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="Hanshvee Aditya Patil">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
		return;
	}

	echo '<meta name="twitter:card" content="summary">' . "\n";
}
add_action( 'wp_head', 'hanshvee_print_social_meta', 1 );
