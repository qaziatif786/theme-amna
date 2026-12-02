<?php 
/*
///////////////////////////
Enquue js and style
//////////////////////////
*/

function amna_admin_enqueue_styles( $hook ) {
	if ( 'toplevel_page_theme_amna' === $hook ) {
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'amna_admin_css', get_template_directory_uri() . '/assets/admin/css/amna.admin.css', array(), '1.0' );
		wp_enqueue_script( 'amna_admin_js', get_template_directory_uri() . '/assets/admin/js/amna.admin.js', array( 'jquery', 'wp-color-picker' ), '1.0', true );
		wp_localize_script(
			'amna_admin_js',
			'ajax_object',
			array(
				'ajaxurl'    => admin_url( 'admin-ajax.php' ),
				'errorEmpty' => __( 'You need to select one of the options.', 'amna' ),
				'resetNonce' => wp_create_nonce( 'amna_reset_options_nonce' ),
			)
		);
	}
}

add_action( 'admin_enqueue_scripts', 'amna_admin_enqueue_styles' );


