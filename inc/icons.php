<?php
/**
 * Inline SVG icons. No icon font and no external request.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decorative icon markup.
 *
 * @param string $name Icon key.
 * @return string
 */
function hanshvee_icon( $name ) {
	$icons = array(
		'leaf'      => '<path d="M5 19s1-7 6-10 8-3 8-3-1 6-4 9-10 4-10 4z"/><path d="M9 14c1.5-1.2 3-2.5 5-3.5"/>',
		'bolt'      => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/>',
		'database'  => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>',
		'gauge'     => '<path d="M5 16a7 7 0 1 1 14 0"/><path d="M12 16l4-4"/><path d="M8 19h8"/>',
		'shield'    => '<path d="M12 3 5 6v6c0 4 3 6.5 7 8 4-1.5 7-4 7-8V6l-7-3z"/>',
		'code'      => '<path d="m8 8-4 4 4 4"/><path d="m16 8 4 4-4 4"/><path d="m13 6-2 12"/>',
		'box'       => '<path d="M12 3 4 7v10l8 4 8-4V7l-8-4z"/><path d="M12 21V11"/><path d="m4 7 8 4 8-4"/>',
		'check'     => '<path d="m5 12 5 5L20 7"/>',
		'server'    => '<rect x="3" y="4" width="18" height="6" rx="1.5"/><rect x="3" y="14" width="18" height="6" rx="1.5"/><path d="M7 7h.01M7 17h.01"/>',
		'git'       => '<circle cx="6" cy="6" r="2"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="12" r="2"/><path d="M6 8v8M8 7c6 0 8 2 8 5"/>',
		'github'    => '<path fill="currentColor" stroke="none" d="M12 2C6.5 2 2 6.6 2 12.3c0 4.5 2.9 8.3 6.9 9.7.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.2-3.4-1.2-.4-1.2-1.1-1.5-1.1-1.5-.9-.7.1-.6.1-.6 1 .1 1.5 1.1 1.5 1.1.9 1.6 2.4 1.1 3 .9.1-.7.4-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .9-.3 2.8 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.3 4.7-4.6 5 .4.3.7.9.7 1.9v2.8c0 .3.2.6.7.5A10.2 10.2 0 0 0 22 12.3C22 6.6 17.5 2 12 2z"/>',
		'external'  => '<path d="M14 5h5v5"/><path d="M19 5 10 14"/><path d="M17 13v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h5"/>',
		'arrow'     => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'percent'   => '<circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/><path d="m7 19 10-14"/>',
		'calendar'  => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/>',
		'atom'      => '<circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/><ellipse cx="12" cy="12" rx="9" ry="4"/><ellipse cx="12" cy="12" rx="9" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="4" transform="rotate(120 12 12)"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'linkedin'  => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 11v5M8 8h.01M12 16v-5M12 13a2 2 0 0 1 4 0v3"/>',
		'leetcode'  => '<path d="M8 8 4 12l4 4"/><path d="M12 16h6a2 2 0 0 0 2-2V8"/><path d="M10 12h6"/>',
		'download'  => '<path d="M12 4v10"/><path d="m8 10 4 4 4-4"/><path d="M5 19h14"/>',
		'user'      => '<circle cx="12" cy="8" r="3"/><path d="M5 19c1.5-3 3.8-4.5 7-4.5S17.5 16 19 19"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5h8v2M3 12h18"/>',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',
		'cap'       => '<path d="m2 10 10-5 10 5-10 5-10-5z"/><path d="M6 12v4c2 2 10 2 12 0v-4"/>',
		'award'     => '<circle cx="12" cy="9" r="5"/><path d="m8.5 13.5-1.5 6 5-2.5 5 2.5-1.5-6"/>',
		'compass'   => '<circle cx="12" cy="12" r="9"/><path d="m14.5 9.5-2 5-5 2 2-5 5-2z"/>',
		'mountain'  => '<path d="m3 18 6-9 4 5 2-3 6 7H3z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}
