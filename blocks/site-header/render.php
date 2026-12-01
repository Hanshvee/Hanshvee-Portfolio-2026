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
	<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'hanshvee-portfolio' ); ?>">
		<ul class="site-nav__list">
			<?php foreach ( $nav_items as $item ) : ?>
				<li>
					<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
