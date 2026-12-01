<?php
/**
 * Public profile facts used by theme chrome.
 *
 * Only links that appear in the content reference belong here.
 * Do not add a phone number, student ID, or non-technical campus job.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resume filename inside the theme assets directory.
 *
 * @return string
 */
function hanshvee_resume_filename() {
	return 'hanshvee-patil-resume.pdf';
}

/**
 * First matching file in the theme assets directory.
 *
 * @param string[] $filenames Candidate file names, not paths.
 * @return string Public URL, or an empty string when none of the files exist.
 */
function hanshvee_find_asset( $filenames ) {
	foreach ( $filenames as $filename ) {
		if ( ! is_string( $filename ) || ! preg_match( '/^[A-Za-z0-9._-]+$/', $filename ) ) {
			continue;
		}

		$path = get_template_directory() . '/assets/' . $filename;
		if ( is_file( $path ) ) {
			return get_template_directory_uri() . '/assets/' . $filename;
		}
	}

	return '';
}

/**
 * Public URL for the resume PDF.
 *
 * The file is not shipped with the theme. Drop it in /assets using the filename above.
 *
 * @return string
 */
function hanshvee_resume_url() {
	return get_template_directory_uri() . '/assets/' . hanshvee_resume_filename();
}

/**
 * Profile links that are safe to publish.
 *
 * @return array<int, array<string, string|bool>>
 */
function hanshvee_profile_links() {
	return array(
		array(
			'label'    => __( 'Email', 'hanshvee-portfolio' ),
			'text'     => 'hanshveecloud@gmail.com',
			'url'      => 'mailto:hanshveecloud@gmail.com',
			'external' => false,
			'icon'     => 'mail',
		),
		array(
			'label'    => __( 'LinkedIn', 'hanshvee-portfolio' ),
			'text'     => __( 'LinkedIn', 'hanshvee-portfolio' ),
			'url'      => 'https://www.linkedin.com/in/hanshvee-patil-b5765a28a',
			'external' => true,
			'icon'     => 'linkedin',
		),
		array(
			'label'    => __( 'GitHub', 'hanshvee-portfolio' ),
			'text'     => __( 'GitHub', 'hanshvee-portfolio' ),
			'url'      => 'https://github.com/Hanshvee',
			'external' => true,
			'icon'     => 'github',
		),
		array(
			'label'    => __( 'LeetCode', 'hanshvee-portfolio' ),
			'text'     => __( 'LeetCode', 'hanshvee-portfolio' ),
			'url'      => 'https://leetcode.com/u/hanshvee0606/',
			'external' => true,
			'icon'     => 'leetcode',
		),
	);
}

/**
 * Build an escaped anchor.
 *
 * @param string $url      Destination URL.
 * @param string $text     Visible link text.
 * @param bool   $external Whether the link leaves the site.
 * @param string $icon     Optional decorative icon key.
 * @return string
 */
function hanshvee_link_html( $url, $text, $external = false, $icon = '' ) {
	$attrs     = '';
	$extra     = '';
	$icon_html = is_string( $icon ) ? hanshvee_icon( $icon ) : '';
	$class     = ( '' !== $icon_html ) ? ' class="icon-link"' : '';

	if ( $external ) {
		$attrs = ' target="_blank" rel="noopener noreferrer"';
		$extra = '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'hanshvee-portfolio' ) . '</span>';
	}

	return '<a' . $class . ' href="' . esc_url( $url ) . '"' . $attrs . '>' . $icon_html . esc_html( $text ) . $extra . '</a>';
}
