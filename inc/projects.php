<?php
/**
 * Project post type, fields, and one-time seed.
 *
 * Registered in the theme so activating Hanshvee Portfolio is the only install step.
 * The posts remain in the database if the theme is switched off, but the Projects
 * screen and the home-page cards depend on this theme being active.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/seed-projects.php';

/**
 * Register the project post type.
 */
function hanshvee_register_project_post_type() {
	register_post_type(
		'project',
		array(
			'labels'       => array(
				'name'               => __( 'Projects', 'hanshvee-portfolio' ),
				'singular_name'      => __( 'Project', 'hanshvee-portfolio' ),
				'add_new'            => __( 'Add New', 'hanshvee-portfolio' ),
				'add_new_item'       => __( 'Add New Project', 'hanshvee-portfolio' ),
				'edit_item'          => __( 'Edit Project', 'hanshvee-portfolio' ),
				'new_item'           => __( 'New Project', 'hanshvee-portfolio' ),
				'view_item'          => __( 'View Project', 'hanshvee-portfolio' ),
				'search_items'       => __( 'Search Projects', 'hanshvee-portfolio' ),
				'not_found'          => __( 'No projects found.', 'hanshvee-portfolio' ),
				'not_found_in_trash' => __( 'No projects found in Trash.', 'hanshvee-portfolio' ),
				'all_items'          => __( 'All Projects', 'hanshvee-portfolio' ),
				'menu_name'          => __( 'Projects', 'hanshvee-portfolio' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-portfolio',
			'menu_position' => 5,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug' => 'project',
			),
			'supports'     => array(
				'title',
				'editor',
				'excerpt',
				'thumbnail',
				'revisions',
				'page-attributes',
				'custom-fields',
			),
		)
	);
}
add_action( 'init', 'hanshvee_register_project_post_type' );

/**
 * Allow editors of a project to save its public fields.
 *
 * Returning true keeps the normal edit_post capability check.
 *
 * @return bool
 */
function hanshvee_allow_project_meta_edit() {
	return true;
}

/**
 * Register project fields.
 */
function hanshvee_register_project_meta() {
	$keys = array(
		'hanshvee_summary'    => 'sanitize_textarea_field',
		'hanshvee_tech_stack' => 'sanitize_text_field',
		'hanshvee_github_url' => 'esc_url_raw',
		'hanshvee_demo_url'   => 'esc_url_raw',
		'hanshvee_metrics'    => 'sanitize_textarea_field',
	);

	foreach ( $keys as $key => $sanitize ) {
		register_post_meta(
			'project',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => 'hanshvee_allow_project_meta_edit',
			)
		);
	}
}
add_action( 'init', 'hanshvee_register_project_meta' );

/**
 * Project details meta box.
 */
function hanshvee_add_project_metabox() {
	add_meta_box(
		'hanshvee_project_details',
		__( 'Project details', 'hanshvee-portfolio' ),
		'hanshvee_render_project_metabox',
		'project',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hanshvee_add_project_metabox' );

/**
 * Render the project details fields.
 *
 * @param WP_Post $post Current project.
 */
function hanshvee_render_project_metabox( $post ) {
	wp_nonce_field( 'hanshvee_save_project', 'hanshvee_project_nonce' );

	$summary = (string) get_post_meta( $post->ID, 'hanshvee_summary', true );
	$tech    = (string) get_post_meta( $post->ID, 'hanshvee_tech_stack', true );
	$github  = (string) get_post_meta( $post->ID, 'hanshvee_github_url', true );
	$demo    = (string) get_post_meta( $post->ID, 'hanshvee_demo_url', true );
	$metrics = (string) get_post_meta( $post->ID, 'hanshvee_metrics', true );
	?>
	<p>
		<label for="hanshvee_summary"><strong><?php esc_html_e( 'Summary', 'hanshvee-portfolio' ); ?></strong></label><br>
		<textarea class="widefat" rows="5" id="hanshvee_summary" name="hanshvee_summary"><?php echo esc_textarea( $summary ); ?></textarea>
	</p>
	<p>
		<label for="hanshvee_tech_stack"><strong><?php esc_html_e( 'Tech stack', 'hanshvee-portfolio' ); ?></strong></label><br>
		<input class="widefat" type="text" id="hanshvee_tech_stack" name="hanshvee_tech_stack" value="<?php echo esc_attr( $tech ); ?>">
		<span class="description"><?php esc_html_e( 'Comma-separated. Example: React, FastAPI, Redis', 'hanshvee-portfolio' ); ?></span>
	</p>
	<p>
		<label for="hanshvee_github_url"><strong><?php esc_html_e( 'GitHub URL', 'hanshvee-portfolio' ); ?></strong></label><br>
		<input class="widefat" type="url" id="hanshvee_github_url" name="hanshvee_github_url" value="<?php echo esc_attr( $github ); ?>">
	</p>
	<p>
		<label for="hanshvee_demo_url"><strong><?php esc_html_e( 'Live demo URL', 'hanshvee-portfolio' ); ?></strong></label><br>
		<input class="widefat" type="url" id="hanshvee_demo_url" name="hanshvee_demo_url" value="<?php echo esc_attr( $demo ); ?>">
		<span class="description"><?php esc_html_e( 'Leave blank when the project has no live demo.', 'hanshvee-portfolio' ); ?></span>
	</p>
	<p>
		<label for="hanshvee_metrics"><strong><?php esc_html_e( 'Metrics', 'hanshvee-portfolio' ); ?></strong></label><br>
		<textarea class="widefat" rows="4" id="hanshvee_metrics" name="hanshvee_metrics"><?php echo esc_textarea( $metrics ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Leave blank when the project has no reported metrics. Keep numbers exactly as reported.', 'hanshvee-portfolio' ); ?></span>
	</p>
	<?php
}

/**
 * Save project fields.
 *
 * @param int $post_id Project ID.
 */
function hanshvee_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['hanshvee_project_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['hanshvee_project_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'hanshvee_save_project' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'project' !== get_post_type( $post_id ) ) {
		return;
	}

	$summary = isset( $_POST['hanshvee_summary'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hanshvee_summary'] ) ) : '';
	$tech    = isset( $_POST['hanshvee_tech_stack'] ) ? sanitize_text_field( wp_unslash( $_POST['hanshvee_tech_stack'] ) ) : '';
	$github  = isset( $_POST['hanshvee_github_url'] ) ? esc_url_raw( wp_unslash( $_POST['hanshvee_github_url'] ) ) : '';
	$demo    = isset( $_POST['hanshvee_demo_url'] ) ? esc_url_raw( wp_unslash( $_POST['hanshvee_demo_url'] ) ) : '';
	$metrics = isset( $_POST['hanshvee_metrics'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hanshvee_metrics'] ) ) : '';

	update_post_meta( $post_id, 'hanshvee_summary', $summary );
	update_post_meta( $post_id, 'hanshvee_tech_stack', $tech );
	update_post_meta( $post_id, 'hanshvee_github_url', $github );
	update_post_meta( $post_id, 'hanshvee_demo_url', $demo );
	update_post_meta( $post_id, 'hanshvee_metrics', $metrics );
}
add_action( 'save_post_project', 'hanshvee_save_project_meta' );

/**
 * Whether a project slug is already stored.
 *
 * @param string $slug Post slug.
 * @return bool
 */
function hanshvee_project_exists( $slug ) {
	$ids = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => 'project',
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);

	return ! empty( $ids );
}

/**
 * Slugs that must not be seeded again.
 *
 * @return string[]
 */
function hanshvee_retired_project_slugs() {
	return array(
		'veeportfolio',
		'kabaddistrive',
	);
}

/**
 * Move retired project posts to the trash once, for administrators only.
 */
function hanshvee_retire_removed_projects() {
	if ( get_option( 'hanshvee_retired_projects' ) || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	foreach ( hanshvee_retired_project_slugs() as $slug ) {
		$ids = get_posts(
			array(
				'name'             => $slug,
				'post_type'        => 'project',
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);

		foreach ( $ids as $post_id ) {
			wp_trash_post( $post_id );
		}
	}

	update_option( 'hanshvee_retired_projects', '1' );
}
add_action( 'admin_init', 'hanshvee_retire_removed_projects' );
add_action( 'init', 'hanshvee_retire_removed_projects', 15 );

/**
 * Insert any missing original projects.
 */
function hanshvee_seed_projects() {
	$created = 0;
	$failed  = false;

	foreach ( hanshvee_project_definitions() as $project ) {
		if ( in_array( $project['slug'], hanshvee_retired_project_slugs(), true ) ) {
			continue;
		}

		if ( hanshvee_project_exists( $project['slug'] ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'project',
					'post_status'  => 'publish',
					'post_title'   => $project['title'],
					'post_name'    => $project['slug'],
					'post_excerpt' => $project['excerpt'],
					'post_content' => hanshvee_project_content_blocks( $project['paragraphs'] ),
					'menu_order'   => $project['menu_order'],
				)
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$failed = true;
			continue;
		}

		update_post_meta( $post_id, 'hanshvee_summary', wp_slash( $project['summary'] ) );
		update_post_meta( $post_id, 'hanshvee_tech_stack', wp_slash( $project['tech_stack'] ) );
		update_post_meta( $post_id, 'hanshvee_github_url', esc_url_raw( $project['github_url'] ) );
		update_post_meta( $post_id, 'hanshvee_demo_url', esc_url_raw( $project['demo_url'] ) );
		update_post_meta( $post_id, 'hanshvee_metrics', wp_slash( $project['metrics'] ) );
		++$created;
	}

	if ( ! $failed ) {
		update_option( 'hanshvee_projects_seeded', '1' );
		if ( $created > 0 ) {
			update_option( 'hanshvee_seed_notice', '1' );
		}
	}
}

/**
 * Seed on activation and on the first dashboard visit after the code is added.
 */
function hanshvee_maybe_seed_projects() {
	if ( get_option( 'hanshvee_projects_seeded' ) || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	hanshvee_seed_projects();
}
add_action( 'admin_init', 'hanshvee_maybe_seed_projects' );
add_action( 'init', 'hanshvee_maybe_seed_projects', 20 );

/**
 * Seed and refresh permalinks when the theme is activated.
 */
function hanshvee_after_switch_theme() {
	hanshvee_maybe_seed_projects();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hanshvee_after_switch_theme' );

/**
 * Register project permalinks once, including when the theme was already active.
 */
function hanshvee_maybe_flush_project_rewrites() {
	if ( '1' === get_option( 'hanshvee_project_rewrites' ) ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'hanshvee_project_rewrites', '1' );
}
add_action( 'init', 'hanshvee_maybe_flush_project_rewrites', 99 );

/**
 * Tell the editor that the original projects were created.
 */
function hanshvee_seed_admin_notice() {
	if ( ! get_option( 'hanshvee_seed_notice' ) || ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	echo '<div class="notice notice-success is-dismissible"><p>';
	esc_html_e( 'Portfolio projects were added under Projects. They are listed on the home page.', 'hanshvee-portfolio' );
	echo '</p></div>';

	delete_option( 'hanshvee_seed_notice' );
}
add_action( 'admin_notices', 'hanshvee_seed_admin_notice' );

/**
 * Published projects in menu order.
 *
 * @return WP_Query
 */
function hanshvee_get_projects() {
	return new WP_Query(
		array(
			'post_type'      => 'project',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Escape plain text and turn http(s) URLs into links.
 *
 * @param string $text Plain text.
 * @return string
 */
function hanshvee_format_plain_text( $text ) {
	$text = (string) $text;
	if ( '' === trim( $text ) ) {
		return '';
	}

	$parts = preg_split( '/(https?:\/\/[^\s<]+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return wp_kses_post( wpautop( esc_html( $text ) ) );
	}

	$html = '';
	foreach ( $parts as $part ) {
		if ( ! preg_match( '/^https?:\/\//', $part ) ) {
			$html .= esc_html( $part );
			continue;
		}

		$trimmed = rtrim( $part, '.,);]' );
		$suffix  = substr( $part, strlen( $trimmed ) );
		$href    = esc_url( $trimmed );

		if ( ! $href ) {
			$html .= esc_html( $part );
			continue;
		}

		$label = $trimmed;
		if ( 'https://carbonintensity.org.uk' === untrailingslashit( $trimmed ) ) {
			$label = __( 'GB Carbon Intensity API', 'hanshvee-portfolio' );
		}

		$html .= hanshvee_link_html( $href, $label, true );
		$html .= esc_html( $suffix );
	}

	return wp_kses_post( wpautop( $html ) );
}

/**
 * Tech-stack chips.
 *
 * @param string $tech  Comma-separated stack.
 * @param string $title Project title, used in the list label.
 * @return string
 */
function hanshvee_tech_list_html( $tech, $title ) {
	$items = array_filter( array_map( 'trim', explode( ',', (string) $tech ) ) );
	if ( ! $items ) {
		return '';
	}

	$html  = '<ul class="tag-list" aria-label="' . esc_attr(
		sprintf(
			/* translators: %s: project title. */
			__( 'Tech stack for %s', 'hanshvee-portfolio' ),
			$title
		)
	) . '">';

	foreach ( $items as $item ) {
		$html .= '<li>' . esc_html( $item ) . '</li>';
	}

	$html .= '</ul>';

	return $html;
}

/**
 * GitHub and live-demo links. A demo link is omitted when the URL is empty.
 *
 * @param int $post_id Project ID.
 * @return string
 */
function hanshvee_project_links_html( $post_id ) {
	$title  = get_the_title( $post_id );
	$github = (string) get_post_meta( $post_id, 'hanshvee_github_url', true );
	$demo   = (string) get_post_meta( $post_id, 'hanshvee_demo_url', true );
	$html   = '';

	if ( '' !== $github ) {
		$html .= hanshvee_link_html(
			$github,
			sprintf(
				/* translators: %s: project title. */
				__( 'GitHub source for %s', 'hanshvee-portfolio' ),
				$title
			),
			true
		);
	}

	if ( '' !== $demo ) {
		$html .= hanshvee_link_html(
			$demo,
			sprintf(
				/* translators: %s: project title. */
				__( 'Live demo of %s', 'hanshvee-portfolio' ),
				$title
			),
			true
		);
	}

	return $html;
}

/**
 * Featured image, using the project title when the attachment has no alt text.
 *
 * @param int $post_id Project ID.
 * @return string
 */
function hanshvee_project_image_html( $post_id ) {
	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( ! $thumb_id ) {
		return '';
	}

	$alt = (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
	if ( '' === $alt ) {
		$alt = get_the_title( $post_id );
	}

	return wp_get_attachment_image(
		$thumb_id,
		'large',
		false,
		array(
			'class' => 'project-card__image',
			'alt'   => $alt,
		)
	);
}
