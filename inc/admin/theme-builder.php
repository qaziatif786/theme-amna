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
 * Available template locations for Amna Templates.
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
 * Render the Template Settings meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function amna_render_template_settings_metabox( $post ) {
	wp_nonce_field( 'amna_template_settings_nonce', 'amna_template_settings_nonce_field' );

	$types      = amna_template_types();
	$type       = (string) get_post_meta( $post->ID, '_amna_template_type', true );
	$active_raw = get_post_meta( $post->ID, '_amna_template_active', true );

	if ( 'auto-draft' === $post->post_status && '' === $active_raw ) {
		$active = '1';
	} else {
		$active = ( '1' === $active_raw ) ? '1' : '0';
	}
	?>
	<p>
		<label for="amna_template_type"><strong><?php esc_html_e( 'Template Type (Where to Display)', 'amna' ); ?></strong></label>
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
	<p>
		<label>
			<input type="checkbox" name="amna_template_active" value="1" <?php checked( $active, '1' ); ?> />
			<?php esc_html_e( 'Set as Active Template', 'amna' ); ?>
		</label>
	</p>
	<p class="description">
		<?php esc_html_e( 'Only one template can be active per template type. Activating this template will deactivate any other active template of the same type.', 'amna' ); ?>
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

	$active = isset( $_POST['amna_template_active'] ) ? '1' : '0';

	update_post_meta( $post_id, '_amna_template_type', $type );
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
 * Add Template Type and Status columns to the Templates list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function amna_template_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['amna_template_type']   = __( 'Template Type', 'amna' );
			$new_columns['amna_template_status'] = __( 'Status', 'amna' );
		}
		$new_columns[ $key ] = $label;
	}
	return $new_columns;
}
add_filter( 'manage_amna_template_posts_columns', 'amna_template_admin_columns' );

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

	if ( 'amna_template_status' === $column ) {
		$active       = (string) get_post_meta( $post_id, '_amna_template_active', true );
		$is_published = ( 'publish' === get_post_status( $post_id ) );
		$can_toggle   = ( '' !== $type && $is_published );
		$is_active    = ( '1' === $active && $can_toggle );
		$nonce        = wp_create_nonce( 'amna_toggle_template_nonce' );
		?>
		<div class="amna-template-toggle-wrap" data-post-id="<?php echo esc_attr( $post_id ); ?>">
			<label class="amna-template-switch" title="<?php echo $can_toggle ? esc_attr__( 'Toggle active status', 'amna' ) : esc_attr__( 'Publish template and select a Template Type first', 'amna' ); ?>">
				<input
					type="checkbox"
					class="amna-template-toggle-input"
					data-post-id="<?php echo esc_attr( $post_id ); ?>"
					data-nonce="<?php echo esc_attr( $nonce ); ?>"
					<?php checked( $is_active ); ?>
					<?php disabled( ! $can_toggle ); ?>
				/>
				<span class="amna-template-slider"></span>
			</label>
			<span class="amna-template-status-label <?php echo $is_active ? 'is-active' : 'is-inactive'; ?>">
				<?php
				if ( ! $can_toggle ) {
					echo esc_html( '' === $type ? __( 'No Type', 'amna' ) : __( 'Draft', 'amna' ) );
				} else {
					echo esc_html( $is_active ? __( 'Active', 'amna' ) : __( 'Inactive', 'amna' ) );
				}
				?>
			</span>
		</div>
		<?php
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
 * Print toggle switch CSS and JS on the Templates list table screen.
 */
function amna_template_list_table_assets() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'amna_template' !== $screen->post_type ) {
		return;
	}
	?>
	<style>
		.amna-template-toggle-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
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
	</style>
	<script>
	(function () {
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
		}

		document.addEventListener('change', function (e) {
			var input = e.target;
			if (!input.classList || !input.classList.contains('amna-template-toggle-input')) return;

			var postId = input.getAttribute('data-post-id');
			var nonce = input.getAttribute('data-nonce');
			var nextActive = input.checked ? '1' : '0';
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
	})();
	</script>
	<?php
}
add_action( 'admin_footer-edit.php', 'amna_template_list_table_assets' );
