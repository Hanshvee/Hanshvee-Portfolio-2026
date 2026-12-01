<?php
/**
 * Site footer markup.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="site-footer__inner">
	<p class="site-footer__credit">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Hanshvee Aditya Patil</p>
	<nav aria-label="<?php esc_attr_e( 'Contact', 'hanshvee-portfolio' ); ?>">
		<ul class="site-footer__links">
			<?php foreach ( hanshvee_profile_links() as $link ) : ?>
				<li>
					<?php
					echo hanshvee_link_html(
						$link['url'],
						$link['text'],
						! empty( $link['external'] ),
						isset( $link['icon'] ) ? $link['icon'] : ''
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
