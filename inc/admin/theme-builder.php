<?php
/**
 * Amna Theme Builder (Templates Custom Post Type & Frontend Rendering)
 *
 * @package Amna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available template types for Amna Templates.
 *
 * @return array<string, string>
 */
function amna_template_types() {
	return array(
		'header' => __( 'Header', 'amna' ),
		'footer' => __( 'Footer', 'amna' ),
		'blog'   => __( 'Blog / Archive', 'amna' ),
		'single' => __( 'Single Post', 'amna' ),
	);
}

/**
 * Available display locations for Amna Templates.
 *
 * @return array<string, string>
 */
function amna_template_locations() {
	return array(
		'entire_site'    => __( 'Entire Website', 'amna' ),
		'front_page'     => __( 'Home Page', 'amna' ),
		'blog_page'      => __( 'Blog Page', 'amna' ),
		'single_post'    => __( 'Single Post', 'amna' ),
		'all_pages'      => __( 'All Pages', 'amna' ),
		'archives'       => __( 'All Archives', 'amna' ),
		'search'         => __( 'Search Results', 'amna' ),
		'404'            => __( '404 Page', 'amna' ),
		'specific_pages' => __( 'Selected Pages / Posts', 'amna' ),
	);
}

/**
 * Register the amna_template custom post type under Amna Options.
 */
function amna_register_template_cpt() {
	$labels = array(
		'name'                  => _x( 'Templates', 'Post type general name', 'amna' ),
		'singular_name'         => _x( 'Template', 'Post type singular name', 'amna' ),
		'menu_name'             => _x( 'Templates', 'Admin Menu text', 'amna' ),
		'name_admin_bar'        => _x( 'Template', 'Add New on Toolbar', 'amna' ),
		'add_new'               => __( 'Add New', 'amna' ),
		'add_new_item'          => __( 'Add New Template', 'amna' ),
		'new_item'              => __( 'New Template', 'amna' ),
		'edit_item'             => __( 'Edit Template', 'amna' ),
		'view_item'             => __( 'View Template', 'amna' ),
		'all_items'             => __( 'Templates', 'amna' ),
		'search_items'          => __( 'Search Templates', 'amna' ),
		'not_found'             => __( 'No templates found.', 'amna' ),
		'not_found_in_trash'    => __( 'No templates found in Trash.', 'amna' ),
		'filter_items_list'     => __( 'Filter templates list', 'amna' ),
		'items_list_navigation' => __( 'Templates list navigation', 'amna' ),
		'items_list'            => __( 'Templates list', 'amna' ),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => 'theme_amna',
		'query_var'           => true,
		'rewrite'             => false,
		'capability_type'     => 'page',
		'has_archive'         => false,
		'hierarchical'        => false,
		'exclude_from_search' => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => false,
		'supports'            => array( 'title', 'elementor', 'page-attributes' ),
	);

	register_post_type( 'amna_template', $args );
	add_post_type_support( 'amna_template', 'elementor' );
}
add_action( 'init', 'amna_register_template_cpt' );

/**
 * Use Classic Editor layout for amna_template posts.
 *
 * @param bool   $use_block_editor Whether the post type can be edited with the block editor.
 * @param string $post_type        Post type slug.
 * @return bool
 */
function amna_disable_block_editor_for_templates( $use_block_editor, $post_type ) {
	if ( 'amna_template' === $post_type ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'amna_disable_block_editor_for_templates', 10, 2 );

/**
 * Keep Amna Options -> Templates highlighted when adding/editing amna_template.
 *
 * @param string $parent_file Current parent menu file.
 * @return string
 */
function amna_template_highlight_parent_menu( $parent_file ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'amna_template' === $screen->post_type ) {
		return 'theme_amna';
	}
	return $parent_file;
}
add_filter( 'parent_file', 'amna_template_highlight_parent_menu' );

/**
 * Highlight Templates submenu instead of Theme Options when adding/editing amna_template.
 *
 * @param string|null $submenu_file Current submenu file.
 * @return string|null
 */
function amna_template_highlight_submenu( $submenu_file ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'amna_template' === $screen->post_type ) {
		return 'edit.php?post_type=amna_template';
	}
	return $submenu_file;
}
add_filter( 'submenu_file', 'amna_template_highlight_submenu' );

/**
 * Ensure Elementor enables editing for the amna_template post type.
 */
function amna_ensure_elementor_cpt_support() {
	$cpt_support = get_option( 'elementor_cpt_support', array( 'post', 'page' ) );
	if ( ! is_array( $cpt_support ) ) {
		$cpt_support = array( 'post', 'page' );
	}
	if ( ! in_array( 'amna_template', $cpt_support, true ) ) {
		$cpt_support[] = 'amna_template';
		update_option( 'elementor_cpt_support', $cpt_support );
	}

	if ( '1' !== get_option( 'amna_template_rewrite_flushed_v2' ) ) {
		flush_rewrite_rules( false );
		update_option( 'amna_template_rewrite_flushed_v2', '1' );
	}
}
add_action( 'init', 'amna_ensure_elementor_cpt_support', 20 );

/**
 * Register the Template Settings meta box on amna_template edit screens.
 */
function amna_add_template_settings_metabox() {
	add_meta_box(
		'amna_template_settings',
		__( 'Template Settings', 'amna' ),
		'amna_render_template_settings_metabox',
		'amna_template',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'amna_add_template_settings_metabox' );

/**
 * Sanitize an array of post IDs from form input or post meta.
 *
 * @param mixed $raw Raw value.
 * @return int[]
 */
function amna_sanitize_post_id_list( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$ids = array_map( 'absint', wp_unslash( $raw ) );
	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Format a post/page object into a target picker item array.
 *
 * @param WP_Post $item Post object.
 * @return array{id: int, title: string, type_label: string}
 */
function amna_format_target_item( $item ) {
	$item_id    = (int) $item->ID;
	$title      = '' !== trim( (string) $item->post_title ) ? (string) $item->post_title : sprintf( __( '(no title) #%d', 'amna' ), $item_id );
	$type_obj   = get_post_type_object( $item->post_type );
	$type_label = ( $type_obj && isset( $type_obj->labels->singular_name ) ) ? (string) $type_obj->labels->singular_name : (string) $item->post_type;

	return array(
		'id'         => $item_id,
		'title'      => $title,
		'type_label' => $type_label,
	);
}

/**
 * Render a reusable searchable multi-select tag picker for pages and posts.
 *
 * @param string $field_name   Form field base name (without []).
 * @param int[]  $selected_ids Currently selected post IDs.
 * @param string $placeholder  Search input placeholder.
 */
function amna_render_target_picker( $field_name, $selected_ids, $placeholder ) {
	$selected_ids   = amna_sanitize_post_id_list( $selected_ids );
	$selected_posts = array();

	if ( ! empty( $selected_ids ) ) {
		$posts = get_posts(
			array(
				'post_type'      => array( 'page', 'post' ),
				'post_status'    => 'any',
				'post__in'       => $selected_ids,
				'posts_per_page' => count( $selected_ids ),
				'orderby'        => 'post__in',
				'no_found_rows'  => true,
			)
		);
		foreach ( $posts as $item ) {
			$selected_posts[ (int) $item->ID ] = amna_format_target_item( $item );
		}
	}

	$nonce = wp_create_nonce( 'amna_search_targets_nonce' );
	?>
	<div class="amna-target-picker" data-field-name="<?php echo esc_attr( $field_name ); ?>" data-nonce="<?php echo esc_attr( $nonce ); ?>">
		<div class="amna-target-chips">
			<?php foreach ( $selected_ids as $id ) : ?>
				<?php
				if ( ! isset( $selected_posts[ $id ] ) ) {
					continue;
				}
				$info = $selected_posts[ $id ];
				?>
				<span class="amna-target-chip" data-id="<?php echo esc_attr( $info['id'] ); ?>">
					<span class="amna-target-chip-label"><?php echo esc_html( sprintf( '%s (%s)', $info['title'], $info['type_label'] ) ); ?></span>
					<button type="button" class="amna-target-chip-remove" aria-label="<?php esc_attr_e( 'Remove', 'amna' ); ?>">&times;</button>
					<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>[]" value="<?php echo esc_attr( $info['id'] ); ?>" />
				</span>
			<?php endforeach; ?>
		</div>
		<input type="text" class="amna-target-search widefat" placeholder="<?php echo esc_attr( $placeholder ); ?>" autocomplete="off" />
		<div class="amna-target-results" hidden></div>
	</div>
	<?php
}

/**
 * Render the Template Settings meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function amna_render_template_settings_metabox( $post ) {
	wp_nonce_field( 'amna_template_settings_nonce', 'amna_template_settings_nonce_field' );

	$types     = amna_template_types();
	$type      = (string) get_post_meta( $post->ID, '_amna_template_type', true );
	$locations = amna_template_locations();
	$location  = (string) get_post_meta( $post->ID, '_amna_template_location', true );
	if ( '' === $location || ! array_key_exists( $location, $locations ) ) {
		$location = 'entire_site';
	}

	$include_ids = amna_sanitize_post_id_list( get_post_meta( $post->ID, '_amna_template_include_ids', true ) );
	$exclude_ids = amna_sanitize_post_id_list( get_post_meta( $post->ID, '_amna_template_exclude_ids', true ) );

	$active_raw = get_post_meta( $post->ID, '_amna_template_active', true );
	if ( 'auto-draft' === $post->post_status && '' === $active_raw ) {
		$active = '1';
	} else {
		$active = ( '1' === $active_raw ) ? '1' : '0';
	}
	?>
	<p>
		<label for="amna_template_type"><strong><?php esc_html_e( 'Template Type', 'amna' ); ?></strong></label>
	</p>
	<p>
		<select id="amna_template_type" name="amna_template_type" class="widefat">
			<option value=""><?php esc_html_e( '— None —', 'amna' ); ?></option>
			<?php foreach ( $types as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $type, $key ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<div id="amna_template_display_rules" style="<?php echo in_array( $type, array( 'header', 'footer' ), true ) ? '' : 'display:none;'; ?>">
		<p>
			<label for="amna_template_location"><strong><?php esc_html_e( 'Location (Where to Display)', 'amna' ); ?></strong></label>
		</p>
		<p>
			<select id="amna_template_location" name="amna_template_location" class="widefat">
				<?php foreach ( $locations as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $location, $key ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<div id="amna_template_include_wrap" style="<?php echo ( 'specific_pages' === $location ) ? '' : 'display:none;'; ?>">
			<p>
				<label><strong><?php esc_html_e( 'Select Pages / Posts', 'amna' ); ?></strong></label>
			</p>
			<?php amna_render_target_picker( 'amna_template_include_ids', $include_ids, __( 'Search pages or posts to include...', 'amna' ) ); ?>
		</div>
		<p>
			<label><strong><?php esc_html_e( 'Exclude From Pages / Posts', 'amna' ); ?></strong></label>
		</p>
		<?php amna_render_target_picker( 'amna_template_exclude_ids', $exclude_ids, __( 'Search pages or posts to exclude...', 'amna' ) ); ?>
	</div>
	<input type="hidden" id="amna_template_active_input" name="amna_template_active" value="<?php echo esc_attr( $active ); ?>" />
	<p class="description">
		<?php esc_html_e( 'Type to search published pages and posts. Only one template can be active per template type.', 'amna' ); ?>
	</p>
	<?php
}

/**
 * Save Template Settings meta box values.
 *
 * @param int $post_id Saved post ID.
 */
function amna_save_template_settings_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_doing_ajax() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
		return;
	}
	if ( ! isset( $_POST['amna_template_settings_nonce_field'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['amna_template_settings_nonce_field'] ) );
	if ( ! wp_verify_nonce( $nonce, 'amna_template_settings_nonce' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$types = amna_template_types();
	$type  = isset( $_POST['amna_template_type'] ) ? sanitize_key( wp_unslash( $_POST['amna_template_type'] ) ) : '';
	if ( ! array_key_exists( $type, $types ) ) {
		$type = '';
	}

	$locations = amna_template_locations();
	$location  = isset( $_POST['amna_template_location'] ) ? sanitize_key( wp_unslash( $_POST['amna_template_location'] ) ) : 'entire_site';
	if ( ! array_key_exists( $location, $locations ) ) {
		$location = 'entire_site';
	}

	$include_ids = isset( $_POST['amna_template_include_ids'] ) ? amna_sanitize_post_id_list( $_POST['amna_template_include_ids'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$exclude_ids = isset( $_POST['amna_template_exclude_ids'] ) ? amna_sanitize_post_id_list( $_POST['amna_template_exclude_ids'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	$active = ( isset( $_POST['amna_template_active'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['amna_template_active'] ) ) ) ? '1' : '0';

	update_post_meta( $post_id, '_amna_template_type', $type );
	update_post_meta( $post_id, '_amna_template_location', $location );
	update_post_meta( $post_id, '_amna_template_include_ids', $include_ids );
	update_post_meta( $post_id, '_amna_template_exclude_ids', $exclude_ids );
	update_post_meta( $post_id, '_amna_template_active', $active );

	if ( '1' === $active && '' !== $type ) {
		amna_deactivate_other_templates_of_type( $post_id, $type );
	}
}
add_action( 'save_post_amna_template', 'amna_save_template_settings_metabox' );

/**
 * Deactivate any other active templates sharing the same template type.
 *
 * @param int    $post_id Template ID being activated.
 * @param string $type    Template type key.
 * @return int[] Deactivated template IDs.
 */
function amna_deactivate_other_templates_of_type( $post_id, $type ) {
	if ( '' === $type ) {
		return array();
	}

	$other_active = get_posts(
		array(
			'post_type'      => 'amna_template',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'post__not_in'   => array( $post_id ),
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => '_amna_template_type',
					'value' => $type,
				),
				array(
					'key'   => '_amna_template_active',
					'value' => '1',
				),
			),
		)
	);

	$deactivated = array();
	foreach ( $other_active as $other_id ) {
		$other_id = (int) $other_id;
		update_post_meta( $other_id, '_amna_template_active', '0' );
		$deactivated[] = $other_id;
	}

	return $deactivated;
}

/**
 * Add Template Type, Location, and Status columns to the Templates list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function amna_template_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['amna_template_type']     = __( 'Template Type', 'amna' );
			$new_columns['amna_template_location'] = __( 'Location', 'amna' );
			$new_columns['amna_template_status']   = __( 'Status', 'amna' );
		}
		$new_columns[ $key ] = $label;
	}
	return $new_columns;
}
add_filter( 'manage_amna_template_posts_columns', 'amna_template_admin_columns' );

/**
 * Render the Active/Inactive toggle switch HTML for a template.
 *
 * @param int    $post_id    Template post ID.
 * @param bool   $is_active  Whether the toggle is currently checked.
 * @param bool   $can_toggle Whether the toggle input is enabled.
 * @param string $label_text Status label text.
 * @param bool   $use_ajax   Whether toggling fires an immediate AJAX update.
 * @return string
 */
function amna_get_template_toggle_html( $post_id, $is_active, $can_toggle, $label_text, $use_ajax = true ) {
	$nonce = wp_create_nonce( 'amna_toggle_template_nonce' );
	ob_start();
	?>
	<span class="amna-template-toggle-wrap" data-post-id="<?php echo esc_attr( $post_id ); ?>">
		<label class="amna-template-switch" title="<?php echo $can_toggle ? esc_attr__( 'Toggle active status', 'amna' ) : esc_attr__( 'Publish template and select a Template Type first', 'amna' ); ?>">
			<input
				type="checkbox"
				class="amna-template-toggle-input"
				data-post-id="<?php echo esc_attr( $post_id ); ?>"
				data-nonce="<?php echo esc_attr( $nonce ); ?>"
				data-ajax="<?php echo $use_ajax ? '1' : '0'; ?>"
				<?php checked( $is_active ); ?>
				<?php disabled( ! $can_toggle ); ?>
			/>
			<span class="amna-template-slider"></span>
		</label>
		<span class="amna-template-status-label <?php echo $is_active ? 'is-active' : 'is-inactive'; ?>">
			<?php echo esc_html( $label_text ); ?>
		</span>
	</span>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render custom column values in the Templates list table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Row post ID.
 */
function amna_template_admin_column_content( $column, $post_id ) {
	$types = amna_template_types();
	$type  = (string) get_post_meta( $post_id, '_amna_template_type', true );

	if ( 'amna_template_type' === $column ) {
		echo esc_html( isset( $types[ $type ] ) ? $types[ $type ] : '—' );
		return;
	}

	if ( 'amna_template_location' === $column ) {
		if ( ! in_array( $type, array( 'header', 'footer' ), true ) ) {
			echo '—';
			return;
		}

		$locations = amna_template_locations();
		$location  = (string) get_post_meta( $post_id, '_amna_template_location', true );
		if ( '' === $location || ! array_key_exists( $location, $locations ) ) {
			$location = 'entire_site';
		}

		$label = $locations[ $location ];
		if ( 'specific_pages' === $location ) {
			$include_ids = amna_sanitize_post_id_list( get_post_meta( $post_id, '_amna_template_include_ids', true ) );
			$label      .= sprintf( ' (%d)', count( $include_ids ) );
		}
		echo esc_html( $label );

		$exclude_ids = amna_sanitize_post_id_list( get_post_meta( $post_id, '_amna_template_exclude_ids', true ) );
		if ( ! empty( $exclude_ids ) ) {
			echo '<br><small class="description">';
			echo esc_html(
				sprintf(
					/* translators: %d: number of excluded pages or posts */
					_n( 'Excludes %d item', 'Excludes %d items', count( $exclude_ids ), 'amna' ),
					count( $exclude_ids )
				)
			);
			echo '</small>';
		}
		return;
	}

	if ( 'amna_template_status' === $column ) {
		$active       = (string) get_post_meta( $post_id, '_amna_template_active', true );
		$is_published = ( 'publish' === get_post_status( $post_id ) );
		$can_toggle   = ( '' !== $type && $is_published );
		$is_active    = ( '1' === $active && $can_toggle );
		$label_text   = ! $can_toggle
			? ( '' === $type ? __( 'No Type', 'amna' ) : __( 'Draft', 'amna' ) )
			: ( $is_active ? __( 'Active', 'amna' ) : __( 'Inactive', 'amna' ) );

		echo amna_get_template_toggle_html( $post_id, $is_active, $can_toggle, $label_text, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'manage_amna_template_posts_custom_column', 'amna_template_admin_column_content', 10, 2 );

/**
 * AJAX handler to toggle a template's active status from the list table.
 */
function amna_ajax_toggle_template_status() {
	check_ajax_referer( 'amna_toggle_template_nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( ! $post_id || 'amna_template' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied.', 'amna' ) ), 403 );
	}

	$type = (string) get_post_meta( $post_id, '_amna_template_type', true );
	if ( '' === $type || 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Template must be published with a Template Type selected.', 'amna' ) ), 400 );
	}

	$new_active  = ( isset( $_POST['active'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['active'] ) ) ) ? '1' : '0';
	$deactivated = array();

	update_post_meta( $post_id, '_amna_template_active', $new_active );
	if ( '1' === $new_active ) {
		$deactivated = amna_deactivate_other_templates_of_type( $post_id, $type );
	}

	wp_send_json_success(
		array(
			'post_id'     => $post_id,
			'active'      => $new_active,
			'deactivated' => $deactivated,
		)
	);
}
add_action( 'wp_ajax_amna_toggle_template_status', 'amna_ajax_toggle_template_status' );

/**
 * AJAX handler to search published pages and posts for the template target picker.
 */
function amna_ajax_search_template_targets() {
	check_ajax_referer( 'amna_search_targets_nonce', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied.', 'amna' ) ), 403 );
	}

	$search = '';
	if ( isset( $_GET['s'] ) ) {
		$search = sanitize_text_field( wp_unslash( $_GET['s'] ) );
	} elseif ( isset( $_POST['s'] ) ) {
		$search = sanitize_text_field( wp_unslash( $_POST['s'] ) );
	}

	$query_args = array(
		'post_type'      => array( 'page', 'post' ),
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);
	if ( '' !== $search ) {
		$query_args['s'] = $search;
	}

	$items   = get_posts( $query_args );
	$results = array();
	foreach ( $items as $item ) {
		$results[] = amna_format_target_item( $item );
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_amna_search_template_targets', 'amna_ajax_search_template_targets' );

/**
 * Print toggle switch CSS, JS, and Edit/Add screen header toggle for amna_template.
 */
function amna_template_toggle_assets() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'amna_template' !== $screen->post_type ) {
		return;
	}

	$is_editor_screen = in_array( $screen->base, array( 'post' ), true );
	$is_list_screen   = ( 'edit' === $screen->base );
	$header_toggle    = '';
	if ( $is_editor_screen ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			$type         = (string) get_post_meta( $post->ID, '_amna_template_type', true );
			$active_raw   = get_post_meta( $post->ID, '_amna_template_active', true );
			$is_published = ( 'publish' === $post->post_status );
			$is_active    = ( 'auto-draft' === $post->post_status && '' === $active_raw ) ? true : ( '1' === $active_raw );
			$use_ajax     = ( $is_published && '' !== $type );
			$label_text   = $is_active ? __( 'Active', 'amna' ) : __( 'Inactive', 'amna' );
			$header_toggle = amna_get_template_toggle_html( $post->ID, $is_active, true, $label_text, $use_ajax );
		}
	}
	?>
	<style>
		.amna-template-toggle-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			vertical-align: middle;
		}
		.amna-template-header-toggle {
			margin-left: 12px;
			position: relative;
			top: -2px;
		}
		.amna-template-switch {
			position: relative;
			display: inline-block;
			width: 38px;
			height: 20px;
			margin: 0;
		}
		.amna-template-switch input {
			opacity: 0;
			width: 0;
			height: 0;
		}
		.amna-template-slider {
			position: absolute;
			cursor: pointer;
			inset: 0;
			background-color: #c3c4c7;
			transition: background-color 0.2s ease;
			border-radius: 20px;
		}
		.amna-template-slider::before {
			position: absolute;
			content: "";
			height: 14px;
			width: 14px;
			left: 3px;
			bottom: 3px;
			background-color: #fff;
			transition: transform 0.2s ease;
			border-radius: 50%;
		}
		.amna-template-switch input:checked + .amna-template-slider {
			background-color: #00a32a;
		}
		.amna-template-switch input:checked + .amna-template-slider::before {
			transform: translateX(18px);
		}
		.amna-template-switch input:disabled + .amna-template-slider {
			opacity: 0.5;
			cursor: not-allowed;
		}
		.amna-template-status-label {
			font-size: 12px;
			font-weight: 600;
		}
		.amna-template-status-label.is-active {
			color: #137333;
		}
		.amna-template-status-label.is-inactive {
			color: #5f6368;
		}
		.amna-target-picker {
			position: relative;
			margin-bottom: 12px;
		}
		.amna-target-chips {
			display: flex;
			flex-wrap: wrap;
			gap: 6px;
			margin-bottom: 6px;
		}
		.amna-target-chips:empty {
			display: none;
		}
		.amna-target-chip {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 3px 8px;
			background: #f0f0f1;
			border: 1px solid #c3c4c7;
			border-radius: 3px;
			font-size: 12px;
			line-height: 1.4;
		}
		.amna-target-chip-remove {
			border: 0;
			background: transparent;
			color: #50575e;
			cursor: pointer;
			padding: 0 2px;
			font-size: 15px;
			line-height: 1;
		}
		.amna-target-chip-remove:hover {
			color: #d63638;
		}
		.amna-target-results {
			position: absolute;
			left: 0;
			right: 0;
			z-index: 1000;
			background: #fff;
			border: 1px solid #8c8f94;
			border-top: 0;
			max-height: 220px;
			overflow-y: auto;
			box-shadow: 0 3px 6px rgba(0, 0, 0, 0.12);
		}
		.amna-target-result-item {
			display: flex;
			justify-content: space-between;
			align-items: center;
			width: 100%;
			padding: 7px 10px;
			border: 0;
			background: #fff;
			text-align: left;
			cursor: pointer;
			font-size: 13px;
		}
		.amna-target-result-item:hover {
			background: #f0f6fc;
		}
		.amna-target-result-type {
			color: #646970;
			font-size: 11px;
			margin-left: 8px;
		}
		.amna-target-empty {
			padding: 8px 10px;
			color: #646970;
			font-size: 12px;
		}
		#amna-import-box {
			margin: 12px 0 16px;
			padding: 16px;
			background: #fff;
			border: 1px solid #c3c4c7;
			border-left: 4px solid #2271b1;
			max-width: 560px;
		}
		#amna-import-box h3 {
			margin: 0 0 10px;
			font-size: 14px;
		}
		#amna-import-box .amna-import-form-row {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 10px;
		}
	</style>
	<?php if ( '' !== $header_toggle ) : ?>
		<template id="amna-header-toggle-tpl"><?php echo $header_toggle; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></template>
	<?php endif; ?>
	<?php if ( $is_list_screen ) : ?>
		<template id="amna-import-ui-tpl">
			<button type="button" id="amna-import-toggle-btn" class="page-title-action"><?php esc_html_e( 'Import Template', 'amna' ); ?></button>
			<div id="amna-import-box" hidden>
				<h3><?php esc_html_e( 'Import Amna Template JSON', 'amna' ); ?></h3>
				<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="amna_import_template_json" />
					<?php wp_nonce_field( 'amna_import_template_nonce', 'amna_import_template_nonce_field' ); ?>
					<div class="amna-import-form-row">
						<input type="file" name="amna_template_json_file" accept=".json,application/json" required />
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Import Template', 'amna' ); ?></button>
					</div>
				</form>
			</div>
		</template>
	<?php endif; ?>
	<script>
	(function () {
		var tpl = document.getElementById('amna-header-toggle-tpl');
		if (tpl) {
			var anchor = document.querySelector('.wrap .page-title-action') || document.querySelector('.wrap h1.wp-heading-inline');
			if (anchor && anchor.parentNode) {
				var holder = document.createElement('span');
				holder.innerHTML = tpl.innerHTML.trim();
				var toggleEl = holder.firstElementChild;
				if (toggleEl) {
					toggleEl.classList.add('amna-template-header-toggle');
					anchor.parentNode.insertBefore(toggleEl, anchor.nextSibling);
				}
			}
		}

		var importTpl = document.getElementById('amna-import-ui-tpl');
		if (importTpl) {
			var importHolder = document.createElement('div');
			importHolder.innerHTML = importTpl.innerHTML.trim();
			var importBtn = importHolder.querySelector('#amna-import-toggle-btn');
			var importBox = importHolder.querySelector('#amna-import-box');
			var addBtn = document.querySelector('.wrap .page-title-action') || document.querySelector('.wrap h1.wp-heading-inline');
			var headerEnd = document.querySelector('.wrap .wp-header-end') || document.querySelector('hr.wp-header-end');
			if (importBtn && addBtn && addBtn.parentNode) {
				addBtn.parentNode.insertBefore(importBtn, addBtn.nextSibling);
			}
			if (importBox) {
				if (headerEnd && headerEnd.parentNode) {
					headerEnd.parentNode.insertBefore(importBox, headerEnd.nextSibling);
				} else if (addBtn && addBtn.parentNode) {
					addBtn.parentNode.insertBefore(importBox, addBtn.nextSibling);
				}
			}
			if (importBtn && importBox) {
				importBtn.addEventListener('click', function () {
					importBox.hidden = !importBox.hidden;
				});
			}
		}

		function setRowState(postId, isActive) {
			var wrap = document.querySelector('.amna-template-toggle-wrap[data-post-id="' + postId + '"]');
			if (!wrap) return;
			var input = wrap.querySelector('.amna-template-toggle-input');
			var label = wrap.querySelector('.amna-template-status-label');
			if (input) input.checked = isActive;
			if (label) {
				label.textContent = isActive ? '<?php echo esc_js( __( 'Active', 'amna' ) ); ?>' : '<?php echo esc_js( __( 'Inactive', 'amna' ) ); ?>';
				label.classList.toggle('is-active', isActive);
				label.classList.toggle('is-inactive', !isActive);
			}
			var hiddenInput = document.getElementById('amna_template_active_input');
			if (hiddenInput) {
				hiddenInput.value = isActive ? '1' : '0';
			}
		}

		document.addEventListener('change', function (e) {
			var input = e.target;
			if (!input.classList || !input.classList.contains('amna-template-toggle-input')) return;

			var postId = input.getAttribute('data-post-id');
			var nonce = input.getAttribute('data-nonce');
			var useAjax = input.getAttribute('data-ajax') === '1';
			var nextActive = input.checked ? '1' : '0';

			setRowState(postId, nextActive === '1');
			if (!useAjax) {
				return;
			}

			input.disabled = true;

			var body = new URLSearchParams();
			body.append('action', 'amna_toggle_template_status');
			body.append('nonce', nonce);
			body.append('post_id', postId);
			body.append('active', nextActive);

			fetch(ajaxurl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			})
			.then(function (res) { return res.json(); })
			.then(function (json) {
				input.disabled = false;
				if (!json || !json.success) {
					setRowState(postId, nextActive !== '1');
					alert((json && json.data && json.data.message) ? json.data.message : '<?php echo esc_js( __( 'Failed to update template status.', 'amna' ) ); ?>');
					return;
				}
				setRowState(postId, json.data.active === '1');
				if (Array.isArray(json.data.deactivated)) {
					json.data.deactivated.forEach(function (otherId) {
						setRowState(String(otherId), false);
					});
				}
			})
			.catch(function () {
				input.disabled = false;
				setRowState(postId, nextActive !== '1');
			});
		});

		function getSelectedIds(picker) {
			var ids = {};
			picker.querySelectorAll('.amna-target-chip').forEach(function (chip) {
				ids[chip.getAttribute('data-id')] = true;
			});
			return ids;
		}

		function addChip(picker, item) {
			var id = String(item.id);
			if (getSelectedIds(picker)[id]) return;

			var chipsWrap = picker.querySelector('.amna-target-chips');
			var fieldName = picker.getAttribute('data-field-name');
			var chip = document.createElement('span');
			chip.className = 'amna-target-chip';
			chip.setAttribute('data-id', id);

			var label = document.createElement('span');
			label.className = 'amna-target-chip-label';
			label.textContent = item.title + ' (' + item.type_label + ')';

			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'amna-target-chip-remove';
			btn.setAttribute('aria-label', '<?php echo esc_js( __( 'Remove', 'amna' ) ); ?>');
			btn.innerHTML = '&times;';

			var hidden = document.createElement('input');
			hidden.type = 'hidden';
			hidden.name = fieldName + '[]';
			hidden.value = id;

			chip.appendChild(label);
			chip.appendChild(btn);
			chip.appendChild(hidden);
			chipsWrap.appendChild(chip);
		}

		function renderResults(picker, items) {
			var resultsEl = picker.querySelector('.amna-target-results');
			var selected = getSelectedIds(picker);
			resultsEl.innerHTML = '';

			var filtered = (items || []).filter(function (item) {
				return !selected[String(item.id)];
			});

			if (!filtered.length) {
				var empty = document.createElement('div');
				empty.className = 'amna-target-empty';
				empty.textContent = '<?php echo esc_js( __( 'No matching pages or posts found.', 'amna' ) ); ?>';
				resultsEl.appendChild(empty);
				resultsEl.hidden = false;
				return;
			}

			filtered.forEach(function (item) {
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'amna-target-result-item';

				var titleSpan = document.createElement('span');
				titleSpan.textContent = item.title;

				var typeSpan = document.createElement('span');
				typeSpan.className = 'amna-target-result-type';
				typeSpan.textContent = item.type_label;

				btn.appendChild(titleSpan);
				btn.appendChild(typeSpan);
				btn.addEventListener('click', function () {
					addChip(picker, item);
					var searchInput = picker.querySelector('.amna-target-search');
					if (searchInput) searchInput.value = '';
					resultsEl.hidden = true;
				});
				resultsEl.appendChild(btn);
			});

			resultsEl.hidden = false;
		}

		document.querySelectorAll('.amna-target-picker').forEach(function (picker) {
			var searchInput = picker.querySelector('.amna-target-search');
			var resultsEl = picker.querySelector('.amna-target-results');
			var nonce = picker.getAttribute('data-nonce');
			var timer = null;

			function runSearch(query) {
				var url = ajaxurl + '?action=amna_search_template_targets&nonce=' + encodeURIComponent(nonce) + '&s=' + encodeURIComponent(query);
				fetch(url, { credentials: 'same-origin' })
					.then(function (res) { return res.json(); })
					.then(function (json) {
						if (json && json.success) {
							renderResults(picker, json.data);
						}
					})
					.catch(function () {});
			}

			if (searchInput) {
				searchInput.addEventListener('input', function () {
					clearTimeout(timer);
					var val = searchInput.value.trim();
					timer = setTimeout(function () {
						runSearch(val);
					}, 200);
				});
				searchInput.addEventListener('focus', function () {
					if (resultsEl && resultsEl.hidden) {
						runSearch(searchInput.value.trim());
					}
				});
			}

			picker.addEventListener('click', function (e) {
				var removeBtn = e.target.closest ? e.target.closest('.amna-target-chip-remove') : null;
				if (removeBtn) {
					var chip = removeBtn.closest('.amna-target-chip');
					if (chip) chip.remove();
				}
			});
		});

		document.addEventListener('click', function (e) {
			document.querySelectorAll('.amna-target-picker').forEach(function (picker) {
				if (!picker.contains(e.target)) {
					var resultsEl = picker.querySelector('.amna-target-results');
					if (resultsEl) resultsEl.hidden = true;
				}
			});
		});

		var typeSelect = document.getElementById('amna_template_type');
		var displayRulesWrap = document.getElementById('amna_template_display_rules');
		if (typeSelect && displayRulesWrap) {
			function toggleDisplayRules() {
				var val = typeSelect.value;
				displayRulesWrap.style.display = (val === 'header' || val === 'footer') ? '' : 'none';
			}
			typeSelect.addEventListener('change', toggleDisplayRules);
			toggleDisplayRules();
		}

		var locSelect = document.getElementById('amna_template_location');
		var includeWrap = document.getElementById('amna_template_include_wrap');
		if (locSelect && includeWrap) {
			function toggleIncludeWrap() {
				includeWrap.style.display = (locSelect.value === 'specific_pages') ? '' : 'none';
			}
			locSelect.addEventListener('change', toggleIncludeWrap);
			toggleIncludeWrap();
		}
	})();
	</script>
	<?php
}
add_action( 'admin_footer-edit.php', 'amna_template_toggle_assets' );
add_action( 'admin_footer-post.php', 'amna_template_toggle_assets' );
add_action( 'admin_footer-post-new.php', 'amna_template_toggle_assets' );

/**
 * Add an "Export JSON" row action to amna_template list table rows.
 *
 * @param array<string, string> $actions Existing row actions.
 * @param WP_Post               $post    Row post object.
 * @return array<string, string>
 */
function amna_template_row_actions( $actions, $post ) {
	if ( ! ( $post instanceof WP_Post ) || 'amna_template' !== $post->post_type || 'trash' === $post->post_status ) {
		return $actions;
	}
	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}

	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=amna_export_template_json&post_id=' . $post->ID ),
		'amna_export_template_' . $post->ID
	);

	$actions['amna_export_json'] = sprintf(
		'<a href="%s">%s</a>',
		esc_url( $url ),
		esc_html__( 'Export JSON', 'amna' )
	);

	return $actions;
}
add_filter( 'post_row_actions', 'amna_template_row_actions', 10, 2 );

/**
 * Handle exporting an amna_template post and its Elementor/display metadata as JSON.
 */
function amna_handle_export_template_json() {
	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	if ( ! $post_id ) {
		wp_die( esc_html__( 'Invalid template ID.', 'amna' ), 400 );
	}

	check_admin_referer( 'amna_export_template_' . $post_id );

	if ( 'amna_template' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'Permission denied.', 'amna' ), 403 );
	}

	$post               = get_post( $post_id );
	$raw_elementor_data = get_post_meta( $post_id, '_elementor_data', true );
	if ( is_string( $raw_elementor_data ) && '' !== $raw_elementor_data ) {
		$decoded        = json_decode( $raw_elementor_data, true );
		$elementor_data = is_array( $decoded ) ? $decoded : array();
	} elseif ( is_array( $raw_elementor_data ) ) {
		$elementor_data = $raw_elementor_data;
	} else {
		$elementor_data = array();
	}

	$page_settings = get_post_meta( $post_id, '_elementor_page_settings', true );
	$export_data   = array(
		'title'          => $post ? $post->post_title : '',
		'type'           => (string) get_post_meta( $post_id, '_amna_template_type', true ),
		'location'       => (string) get_post_meta( $post_id, '_amna_template_location', true ),
		'include_ids'    => amna_sanitize_post_id_list( get_post_meta( $post_id, '_amna_template_include_ids', true ) ),
		'exclude_ids'    => amna_sanitize_post_id_list( get_post_meta( $post_id, '_amna_template_exclude_ids', true ) ),
		'page_settings'  => is_array( $page_settings ) ? $page_settings : array(),
		'elementor_data' => $elementor_data,
	);

	$slug     = ( $post && '' !== $post->post_name ) ? $post->post_name : (string) $post_id;
	$filename = sanitize_file_name( 'amna-template-' . $slug . '.json' );

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	echo wp_json_encode( $export_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'admin_post_amna_export_template_json', 'amna_handle_export_template_json' );

/**
 * Handle importing an amna_template JSON file.
 */
function amna_handle_import_template_json() {
	$redirect_base = admin_url( 'edit.php?post_type=amna_template' );

	if ( ! isset( $_POST['amna_import_template_nonce_field'] ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['amna_import_template_nonce_field'] ) );
	if ( ! wp_verify_nonce( $nonce, 'amna_import_template_nonce' ) || ! current_user_can( 'edit_pages' ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	if ( empty( $_FILES['amna_template_json_file']['tmp_name'] ) || ! empty( $_FILES['amna_template_json_file']['error'] ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	$tmp_name = $_FILES['amna_template_json_file']['tmp_name']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! is_uploaded_file( $tmp_name ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	$raw_json = file_get_contents( $tmp_name ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$data     = is_string( $raw_json ) ? json_decode( $raw_json, true ) : null;
	if ( ! is_array( $data ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	$content = null;
	if ( isset( $data['elementor_data'] ) && is_array( $data['elementor_data'] ) ) {
		$content = $data['elementor_data'];
	} elseif ( isset( $data['content'] ) && is_array( $data['content'] ) ) {
		$content = $data['content'];
	}

	if ( ! is_array( $content ) ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	$title = ! empty( $data['title'] ) ? sanitize_text_field( (string) $data['title'] ) : __( 'Imported Template', 'amna' );
	$new_id = wp_insert_post(
		array(
			'post_type'   => 'amna_template',
			'post_status' => 'publish',
			'post_title'  => $title,
		),
		true
	);

	if ( is_wp_error( $new_id ) || ! $new_id ) {
		wp_safe_redirect( add_query_arg( 'amna_import_error', '1', $redirect_base ) );
		exit;
	}

	update_post_meta( $new_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $new_id, '_elementor_template_type', 'wp-post' );
	update_post_meta( $new_id, '_elementor_data', wp_slash( wp_json_encode( $content ) ) );
	update_post_meta( $new_id, '_amna_template_active', '0' );

	if ( isset( $data['page_settings'] ) && is_array( $data['page_settings'] ) ) {
		update_post_meta( $new_id, '_elementor_page_settings', $data['page_settings'] );
	}

	$amna_settings = ( isset( $data['amna_settings'] ) && is_array( $data['amna_settings'] ) ) ? $data['amna_settings'] : array();
	$types         = amna_template_types();
	$locations     = amna_template_locations();

	$raw_type = '';
	foreach ( array(
		$amna_settings['template_type'] ?? '',
		$amna_settings['type'] ?? '',
		$data['template_type'] ?? '',
		$data['type'] ?? '',
	) as $candidate_type ) {
		$candidate_key = sanitize_key( (string) $candidate_type );
		if ( '' !== $candidate_key && array_key_exists( $candidate_key, $types ) ) {
			$raw_type = $candidate_key;
			break;
		}
	}
	if ( '' !== $raw_type ) {
		update_post_meta( $new_id, '_amna_template_type', $raw_type );
	}

	$raw_location = $amna_settings['location'] ?? ( $data['location'] ?? '' );
	$location     = sanitize_key( (string) $raw_location );
	if ( '' !== $location && array_key_exists( $location, $locations ) ) {
		update_post_meta( $new_id, '_amna_template_location', $location );
	}

	$raw_include = $amna_settings['include_ids'] ?? ( $data['include_ids'] ?? null );
	if ( is_array( $raw_include ) ) {
		update_post_meta( $new_id, '_amna_template_include_ids', amna_sanitize_post_id_list( $raw_include ) );
	}

	$raw_exclude = $amna_settings['exclude_ids'] ?? ( $data['exclude_ids'] ?? null );
	if ( is_array( $raw_exclude ) ) {
		update_post_meta( $new_id, '_amna_template_exclude_ids', amna_sanitize_post_id_list( $raw_exclude ) );
	}

	wp_safe_redirect( add_query_arg( 'amna_imported', '1', $redirect_base ) );
	exit;
}
add_action( 'admin_post_amna_import_template_json', 'amna_handle_import_template_json' );

/**
 * Display admin notices after importing a template JSON file.
 */
function amna_template_import_notices() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit' !== $screen->base || 'amna_template' !== $screen->post_type ) {
		return;
	}

	if ( isset( $_GET['amna_imported'] ) && '1' === $_GET['amna_imported'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
			esc_html__( 'Template imported successfully (inactive by default).', 'amna' )
		);
	} elseif ( isset( $_GET['amna_import_error'] ) && '1' === $_GET['amna_import_error'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		printf(
			'<div class="notice notice-error is-dismissible"><p>%s</p></div>',
			esc_html__( 'Failed to import template. Please upload a valid Amna or Elementor template JSON file.', 'amna' )
		);
	}
}
add_action( 'admin_notices', 'amna_template_import_notices' );
