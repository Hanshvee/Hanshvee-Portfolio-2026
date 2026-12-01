<?php
/**
 * Home-page project cards.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$query = hanshvee_get_projects();
?>
<section class="section reveal" id="projects" aria-labelledby="projects-heading">
	<div class="wrap">
		<div class="section__header">
			<h2 id="projects-heading"><?php esc_html_e( 'Featured projects', 'hanshvee-portfolio' ); ?></h2>
		</div>
		<?php if ( ! $query->have_posts() ) : ?>
			<p><?php esc_html_e( 'Projects will show here after you open the WordPress dashboard once, so the theme can add them.', 'hanshvee-portfolio' ); ?></p>
		<?php else : ?>
			<div class="project-grid">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$post_id = get_the_ID();
					$title   = get_the_title();
					$excerpt = (string) get_post_field( 'post_excerpt', $post_id, 'raw' );
					$summary = (string) get_post_meta( $post_id, 'hanshvee_summary', true );
					$metrics = (string) get_post_meta( $post_id, 'hanshvee_metrics', true );
					$tech    = (string) get_post_meta( $post_id, 'hanshvee_tech_stack', true );
					?>
					<article class="card project-card reveal">
						<?php echo hanshvee_project_image_html( $post_id ); ?>
						<h3>
							<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( $title ); ?></a>
						</h3>
						<?php if ( '' !== trim( $excerpt ) ) : ?>
							<p class="meta"><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>
						<?php echo hanshvee_format_plain_text( $summary ); ?>
						<?php echo hanshvee_format_plain_text( $metrics ); ?>
						<?php echo hanshvee_tech_list_html( $tech, $title ); ?>
						<?php $links = hanshvee_project_links_html( $post_id ); ?>
						<?php if ( '' !== $links ) : ?>
							<p class="project-card__links"><?php echo $links; ?></p>
						<?php endif; ?>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
