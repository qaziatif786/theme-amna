<?php 
$amna_field_keys = ['single' => 'amna_single_page_settings'];
add_action('admin_menu', 'create_amna_theme_options_page');
function create_amna_theme_options_page() {  
    //main theme options page
    add_menu_page('Theme Options', 'Amna Options', 'administrator', 'theme_amna', 'amna_theme_options_page', get_template_directory_uri().'/inc/admin/assets/images/icon.png','3');
    
    //sub pages
    add_submenu_page('theme_amna', 'Amna Options', 'Theme Options', 'administrator', 'theme_amna', 'amna_theme_options_page', 0);
	//add_submenu_page('theme_amna', 'Amna Top Bar', 'Top Bar' , 'administrator', 'theme_amna_topbar', 'amna_theme_topbar_options_page');
    
    add_action('admin_init', 'amna_theme_options_init');
}


function amna_theme_options_init()
{
    	
	///////////////////////////////////////////////////
    //  Adding Settings
    //////////////////////////////////////////////////
	register_setting(
		'amna-fields-group',
		'amna_fields',
		array(
			'sanitize_callback' => 'amna_sanitize_theme_options',
		)
	);
	    
    ///////////////////////////////////////////////////
    //  Adding Sections
    //////////////////////////////////////////////////
	
	add_settings_section(
		'amna_page_settings', //Unique Id
		'Page Settings', // Section Title
		'amna_setting_cb', // Callback Function
		'theme_amna' // Page or Subpage Location 
	);
	

    ///////////////////////////////////////////////////
    //  Adding Fields
    //////////////////////////////////////////////////    
    
	add_settings_field('amna_fields', //Unique Id
	'Amna page Fields', // Field Title
	'amna_fields_cb', // Callback Function
	'theme_amna', // Page or Subpage Location Location
	'amna_page_settings' //Section Location
);
	
}


//Displaying and saving options on logo page
function amna_theme_options_page () {
	settings_errors('theme_amna'); 
	?>
	<div class="wrap flex-tab">
		<form action='options.php' method='post' id="save_amna_fields" class="amna-fields">
			<div class="loader"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/spiner.gif' ?>" > Saving Settings</div>
			<?php 
			settings_fields( 'amna-fields-group' );
			amna_do_settings_sections('theme_amna'); 
			submit_button(); ?>
			<div class="notifysuccess"><p>Settings saved successully...</p></div>
		</form>
	</div>
   <?php 
}

function amna_sanitize_theme_options( $input ) {
	if ( ! is_array( $input ) ) {
		return array();
	}

	$sanitized = array();
	foreach ( $input as $key => $value ) {
		$clean_key = sanitize_key( $key );
		if ( is_array( $value ) ) {
			if ( 'custom' === $clean_key ) {
				$sanitized[ $clean_key ] = array();
				foreach ( $value as $sub_key => $sub_val ) {
					$clean_sub_key = sanitize_key( $sub_key );
					if ( 'css' === $clean_sub_key ) {
						$sanitized[ $clean_key ][ $clean_sub_key ] = wp_strip_all_tags( (string) $sub_val );
					} elseif ( current_user_can( 'unfiltered_html' ) ) {
						$sanitized[ $clean_key ][ $clean_sub_key ] = (string) $sub_val;
					} else {
						$sanitized[ $clean_key ][ $clean_sub_key ] = wp_kses_post( (string) $sub_val );
					}
				}
			} elseif ( 'cpright' === $clean_key ) {
				$sanitized[ $clean_key ] = amna_sanitize_theme_options( $value );
				if ( isset( $value['text'] ) ) {
					$sanitized[ $clean_key ]['text'] = wp_kses_post( (string) $value['text'] );
				}
			} else {
				$sanitized[ $clean_key ] = amna_sanitize_theme_options( $value );
			}
		} else {
			$sanitized[ $clean_key ] = sanitize_text_field( (string) $value );
		}
	}

	return $sanitized;
}

function amna_setting_cb()
{
    echo '';
}

function amna_fields_cb() { 
	?>
	<?php $options = get_option( 'amna_fields'); ?>
	<div class="tab-wrap">
		<div class="tab-content" id="tab1">
			<?php require get_template_directory()  . '/inc/admin/theme_options_logo.php'; ?>
		</div>
		<div class="tab-content" id="tab2">
			<?php require get_template_directory()  . '/inc/admin/theme_options_topbar.php'; ?>
		</div>
		<div class="tab-content" id="tab3">
			<?php require get_template_directory()  . '/inc/admin/theme_options_general.php'; ?>
		</div>
		<div class="tab-content" id="tab4">
			<?php require get_template_directory()  . '/inc/admin/theme_options_header.php'; ?>
		</div>
		<div class="tab-content" id="tab5">
			<?php require get_template_directory()  . '/inc/admin/theme_options_nav.php'; ?>
		</div>
		<div class="tab-content" id="tab6">
			<?php require get_template_directory()  . '/inc/admin/theme_options_footer.php'; ?>
		</div>
		<div class="tab-content" id="tab7">
			<?php require get_template_directory()  . '/inc/admin/theme_options_blog.php'; ?>
		</div>
		<div class="tab-content" id="tab8">
			<?php require get_template_directory()  . '/inc/admin/theme_options_single.php'; ?>
		</div>
		<div class="tab-content" id="tab9">
			<?php require get_template_directory()  . '/inc/admin/theme_options_typography.php'; ?>
		</div>
		<div class="tab-content" id="tab10">
			<?php require get_template_directory()  . '/inc/admin/theme_options_copyright_bar.php'; ?>
		</div>
		<div class="tab-content" id="tab11">
			<?php require get_template_directory()  . '/inc/admin/theme_options_custom_code.php'; ?>
		</div>
		<div class="tab-content" id="tab12">
			<?php require get_template_directory()  . '/inc/admin/theme_options_reset.php'; ?>
		</div>
	</div>
<?php }

///////////////////////////////////////////////////
//  Defining function and fields in function of fields sections
//////////////////////////////////////////////////


function amna_do_settings_sections($page) {
    global $wp_settings_sections, $wp_settings_fields;

    if ( !isset($wp_settings_sections) || !isset($wp_settings_sections[$page]) )
        return;

    foreach( (array) $wp_settings_sections[$page] as $section ) { ?>
        <div class="admin-logo"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/logo-tranparent.png' ?>" ></div>
		<?php 
        call_user_func($section['callback'], $section);
        if ( !isset($wp_settings_fields) ||
             !isset($wp_settings_fields[$page]) ||
             !isset($wp_settings_fields[$page][$section['id']]) )
                continue;
        echo '<div class="settings-form-wrapper">';
        amna_do_settings_fields($page, $section['id']);
        echo '</div>';
    }
}

function amna_do_settings_fields($page, $section) {
    global $wp_settings_fields;

    if ( ! isset( $wp_settings_fields[ $page ][ $section ] ) ) {
        return;
    }

    foreach ( (array) $wp_settings_fields[$page][$section] as $field ) { ?>
        <div class="settings-form-row flex-tab">
			<ul id="tabs">
				<li><a href="#tab1">Logo</a></li>
				<li><a href="#tab2">Top Bar</a></li>
				<li><a href="#tab3">General</a></li>
				<li><a href="#tab4">Header</a></li>
				<li><a href="#tab5">Navigation</a></li>
				<li><a href="#tab6">Footer</a></li>
				<li><a href="#tab7">Blog</a></li>
				<li><a href="#tab8" >Single</a></li>
				<li><a href="#tab9">Typography</a></li>
				<li><a href="#tab10">Copyright</a></li>
				<li><a href="#tab11">Custom Code</a></li>
				<li><a href="#tab12">Reset Options</a></li>
			</ul>
			<?php if ( !empty($field['args']['label_for']) )
				echo '<p><label for="' . $field['args']['label_for'] . '">' .
					$field['title'] . '</label><br />';
			else
			call_user_func($field['callback'], $field['args']);
			echo '</p>';
		echo '</div>';
    }
}

function amna_options_save_ajax() { 
	check_ajax_referer('_wpnonce', '_wpnonce' );
	$data = $_POST;
	unset($data['option_page'], $data['action'], $data['_wpnonce'], $data['_wp_http_referer']);
	//if ( update_option('amna-fields', $data ) )
	if ( update_option('amna_fields', $data ) )
	{ die(1); }
	else { die (0); }           
}
add_action('wp_ajax_save_amna_fields', 'amna_options_save_ajax' );

/**
 * AJAX handler to reset all Amna theme options back to defaults.
 */
function amna_reset_options_ajax() {
	check_ajax_referer( 'amna_reset_options_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied.', 'amna' ) ), 403 );
	}

	update_option( 'amna_fields', amna_get_default_options() );
	wp_send_json_success( array( 'message' => __( 'All theme options have been reset to defaults.', 'amna' ) ) );
}
add_action( 'wp_ajax_amna_reset_options', 'amna_reset_options_ajax' );
?>
