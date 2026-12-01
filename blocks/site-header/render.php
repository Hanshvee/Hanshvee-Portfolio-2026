<?php
/**
 * Site header markup.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items = array(
	array(
		'url'   => home_url( '/#about' ),
		'label' => __( 'About', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#projects' ),
		'label' => __( 'Projects', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#experience' ),
		'label' => __( 'Experience', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#skills' ),
		'label' => __( 'Skills', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#education' ),
		'label' => __( 'Education', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#certifications' ),
		'label' => __( 'Certifications', 'hanshvee-portfolio' ),
	),
	array(
		'url'   => home_url( '/#contact' ),
		'label' => __( 'Contact', 'hanshvee-portfolio' ),
	),
);
?>
<div class="site-header__inner">
	<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span class="site-logo__mark" aria-hidden="true">HP</span>
		<span class="site-logo__text">Hanshvee Patil</span>
	</a>
	<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-label-open="<?php esc_attr_e( 'Menu', 'hanshvee-portfolio' ); ?>" data-label-close="<?php esc_attr_e( 'Close', 'hanshvee-portfolio' ); ?>">
		<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'hanshvee-portfolio' ); ?></span>
	</button>
	<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'hanshvee-portfolio' ); ?>">
		<ul class="site-nav__list">
			<?php foreach ( $nav_items as $item ) : ?>
				<li>
					<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<button class="theme-toggle" type="button" aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch color theme', 'hanshvee-portfolio' ); ?>" data-label-light="<?php esc_attr_e( 'Switch to light theme', 'hanshvee-portfolio' ); ?>" data-label-dark="<?php esc_attr_e( 'Switch to dark theme', 'hanshvee-portfolio' ); ?>">
		<svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
			<path fill="currentColor" d="M14.5 2.2a.75.75 0 0 1 .2.8A7.5 7.5 0 0 0 19 13.5 7.5 7.5 0 0 1 9.7 3.3a.75.75 0 0 1 .8-1.1 9 9 0 1 0 4 0Z"/>
		</svg>
		<svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
			<path fill="currentColor" d="M12 5.25a.75.75 0 0 1-.75-.75V2.5a.75.75 0 0 1 1.5 0V4.5a.75.75 0 0 1-.75.75Zm0 13.5a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 1 .75-.75ZM4.5 12a.75.75 0 0 1-.75.75H1.75a.75.75 0 0 1 0-1.5H3.75A.75.75 0 0 1 4.5 12Zm17.75.75h-2a.75.75 0 0 1 0-1.5h2a.75.75 0 0 1 0 1.5ZM6.1 6.1a.75.75 0 0 1 1.06 0l1.25 1.25a.75.75 0 1 1-1.06 1.06L6.1 7.16a.75.75 0 0 1 0-1.06Zm10.49 10.49a.75.75 0 0 1 1.06 0l1.25 1.25a.75.75 0 0 1-1.06 1.06l-1.25-1.25a.75.75 0 0 1 0-1.06ZM6.1 17.9a.75.75 0 0 1 0-1.06l1.25-1.25a.75.75 0 1 1 1.06 1.06L7.16 17.9a.75.75 0 0 1-1.06 0Zm10.49-10.49 1.25-1.25a.75.75 0 1 1 1.06 1.06l-1.25 1.25a.75.75 0 1 1-1.06-1.06ZM12 7.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9Z"/>
		</svg>
	</button>
</div>
