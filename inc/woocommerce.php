<?php

///////////////////////////////////////////////
//Add Woocommerce Support
//////////////////////////////////////////////
add_theme_support( 'woocommerce' );

/**
 * Change several of the breadcrumb defaults
 */
add_filter( 'woocommerce_breadcrumb_defaults', 'amna_woocommerce_breadcrumbs' );
function amna_woocommerce_breadcrumbs() {
    return array(
            'delimiter'   => ' &#47; ',
            'wrap_before' => '<div class="woocommerce-breadcrumb" itemprop="breadcrumb">',
            'wrap_after'  => '</div>',
            'before'      => '',
            'after'       => '',
            'home'        => _x( 'Home', 'breadcrumb', 'woocommerce' ),
        );
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action( 'woocommerce_before_main_content', 'amna_woocommerce_output_content_wrapper', 10 );
add_action( 'woocommerce_after_main_content', 'amna_add_sidebar_on_product_page', 10 );

function amna_woocommerce_output_content_wrapper() {
	echo '<div id="primary" class="content-area"><div class="site-width"><main id="main" class="site-main" role="main">';
}

function amna_add_sidebar_on_product_page() {
	if ( amna_is_sidebar_active( 'shop' ) ) {
		echo '</main>';
			get_sidebar( 'shop' );
		echo '</div>';
	}
	else {
		echo '</main>';
		echo '</div>';
	}
}