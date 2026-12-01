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
			<h2 id="projects-heading"><?php echo hanshvee_icon( 'layers' ); ?><?php esc_html_e( 'Featured projects', 'hanshvee-portfolio' ); ?></h2>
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
					$summary = (string) get_post_meta( $post_id, 'hanshvee_summary', true );
					$metrics = (string) get_post_meta( $post_id, 'hanshvee_metrics', true );
					$tech    = (string) get_post_meta( $post_id, 'hanshvee_tech_stack', true );
					$kicker  = hanshvee_project_kicker( $post_id );
					?>
					<article class="card project-card reveal">
						<?php echo hanshvee_project_media_html( $post_id ); ?>
						<div class="project-card__body">
							<?php if ( '' !== $kicker ) : ?>
								<p class="project-card__kicker">
									<?php echo hanshvee_icon( hanshvee_project_icon_name( $post_id ) ); ?>
									<span><?php echo esc_html( $kicker ); ?></span>
								</p>
							<?php endif; ?>
							<h3>
								<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( $title ); ?></a>
							</h3>
							<?php if ( '' !== trim( $summary ) ) : ?>
								<p class="project-card__summary"><?php echo esc_html( $summary ); ?></p>
							<?php endif; ?>
							<?php echo hanshvee_tech_list_html( $tech, $title ); ?>
							<?php echo hanshvee_metrics_row_html( $metrics ); ?>
							<?php echo hanshvee_project_actions_html( $post_id ); ?>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
