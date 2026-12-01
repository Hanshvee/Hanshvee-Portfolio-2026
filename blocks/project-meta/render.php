<?php
/**
 * Details for a single project.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_singular( 'project' ) ) {
	return;
}

$part = 'all';
if ( isset( $attributes['part'] ) && in_array( $attributes['part'], array( 'media', 'details' ), true ) ) {
	$part = $attributes['part'];
}

$post_id = get_the_ID();

if ( 'media' === $part ) {
	echo hanshvee_project_media_html( $post_id );
	return;
}

$title   = get_the_title( $post_id );
$excerpt = (string) get_post_field( 'post_excerpt', $post_id, 'raw' );
$summary = (string) get_post_meta( $post_id, 'hanshvee_summary', true );
$metrics = (string) get_post_meta( $post_id, 'hanshvee_metrics', true );
$tech    = (string) get_post_meta( $post_id, 'hanshvee_tech_stack', true );
$body    = (string) get_post_field( 'post_content', $post_id );
$links   = hanshvee_project_links_html( $post_id );
?>
<div class="project-meta">
	<?php if ( 'all' === $part ) : ?>
		<?php echo hanshvee_project_media_html( $post_id ); ?>
	<?php endif; ?>
	<?php if ( '' !== trim( $excerpt ) ) : ?>
		<p class="meta"><?php echo esc_html( $excerpt ); ?></p>
	<?php endif; ?>
	<?php if ( '' === trim( wp_strip_all_tags( $body ) ) ) : ?>
		<?php echo hanshvee_format_plain_text( $summary ); ?>
	<?php endif; ?>
	<?php echo hanshvee_format_plain_text( $metrics ); ?>
	<?php echo hanshvee_tech_list_html( $tech, $title ); ?>
	<?php if ( '' !== $links ) : ?>
		<p class="project-card__links"><?php echo $links; ?></p>
	<?php endif; ?>
	<p><a href="<?php echo esc_url( home_url( '/#projects' ) ); ?>"><?php esc_html_e( 'Back to featured projects', 'hanshvee-portfolio' ); ?></a></p>
</div>
