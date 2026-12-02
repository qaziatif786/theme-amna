<?php
add_action( 'after_setup_theme', 'amna_update_data' );
/**
 * Return the default Amna theme options array.
 *
 * @return array
 */
function amna_get_default_options() {
$amna_logo = get_template_directory_uri().'/assets/images/logo.png';
$my_options = array(
    'site-width' => '1170px',
    'testimonial' => '1',
    'logo'=>array(
        'upload_logo'=> $amna_logo,
        'padding-top' => '0px',
        'padding-right' => '0px',
        'padding-bottom' => '0px',
        'padding-left' => '0px',
        'width' => '160px',
        'height' => 'auto',
    ),
    'topbar'=>array(
        'activate' => '1',
        'background-color' => '#000938',
        'max-width' => '1170px',
        'color' => '#FFF'
    ),
    'header'=>array(
        'sticky-header' => '1',
        'background-color' => '#FFF',
        'max-width' => '1170px',
        'padding-top' => '10px',
        'padding-right' => '0px',
        'padding-bottom' => '10px',
        'padding-left' => '0px',
		'type' => '1',
    ),
	'nav'=>array(
		'padding-top'=> '0px',
		'padding-right'=> '0px',
		'padding-bottom'=> '0px',
		'padding-left'=> '0px',
		'background' => '#ffffff00',
		'menu' => array(
			'padding-left'=> '10px',
			'padding-right' => '10px',
			'color' => '#000',
			'font-size' => '14px',
			'font-weight' => '600',
			'line-height' => '1.5',
			'text-transform' => 'none',
			'hover-color' => '#0080ba',
			'hover-font-weight' => '600',
			'hover-background-color' => 'transparent',
			'active' => array(
				'color' => '#0080ba',
				'font-weight' => '600',
				'background-color' => 'transparent',
			),
		),
		'sub-menu' => array(
			'padding-top'=> '0px',
			'padding-right'=> '0px',
			'padding-bottom'=> '0px',
			'padding-left' => '0px',
			'background-color' => '#fff',
			'background-hover-color' => '#333',
			'color' => '#000',
			'font-size' => '14px',
			'font-weight' => '400',
			'line-height' => '1.5',
			'hover-color' => '#fff',
			'hover-font-weight' => '600',
			'active' => array(
				'color' => '#fff',
				'font-weight' => '600',
				'background-color' => '#333',
			),
		),
		'mobile' => array(
			'toggle-color'         => '#000',
			'background-color'     => '#000938',
			'close-color'          => '#FFF',
			'font-size'            => '14px',
			'color'                => '#FFF',
			'font-weight'          => '500',
			'line-height'          => '1.5',
			'text-transform'       => 'none',
			'padding-top'          => '12px',
			'padding-right'        => '20px',
			'padding-bottom'       => '12px',
			'padding-left'         => '20px',
			'hover-color'          => '#0080ba',
			'active-color'         => '#0080ba',
			'border-color'         => '#2c3563',
			'submenu-toggle-bg'    => '#0080ba',
			'submenu-toggle-color' => '#FFF',
		),
	),
    'footer'=>array(
        'background-color' => '#0080ba',
        'max-width' => '1170px',
        'padding-top' => '30px',
        'padding-right' => '0',
        'padding-bottom' => '30px',
        'padding-left' => '0',
        'heading' => array(
            'font-size' => '20px',
            'color' => '#FFF',
        ),
        'p' => array(
            'font-size' => '14px',
            'color' => '#FFF',
        ),
        'a' => array(
            'font-size' => '14px',
            'color' => '#FFF',
        ),
    ),
    'blog'=>array(
        'layout' => '3',
        'sidebar' => 'Sidebar',
        'featured_img' => '1',
        'header' => array(
                'active' => '1',
                'background-color' => '#0e8c9d',
            ),
        'title' => 
            array(
                'font-size' => '22px',
                'color' => '#000938',
                'font-weight' => '600',
            ),
        'p' => array(
            'font-size' => '16px',
            'color' => '#333',
            'font-weight' => '300',
            'line-height' => '1.5',
        ),
        'a' => array(
            'font-size' => '16px',
            'color' => '#000938',
            'font-weight' => '400',
        ),
        'excerpt' => array(
            'lenght' => '100',
            'read_more' => 'Read more',
        ),
        
    ),
    'single'=>array(
        'layout' => '3',
        'sidebar' => 'Sidebar',
        'featured_img' => '2',
        'header' => array(
                'active' => '1',
                'background-color' => '#000938',
            ),
        'title' => 
            array(
                'font-size' => '28px',
                'color' => '#000938',
                'font-weight' => '600',
                'line-height' => '1.5',
            ),
        'content' => array(
            'font-size' => '16px',
            'color' => '#333',
            'font-weight' => '300',
            'line-height' => '1.5',
        ),
        'a' => array(
            'font-size' => '16px',
            'color' => '#000938',
            'font-weight' => '400',
            'line-height' => '1.5',
        ),
        'meta' => array(
            'author' => '1',
            'datetime' => '1',
            'category' => '1',
        ),
        'relatedpost' => '1',
    ),
    'h1' => array(
        'font-size' => '32px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h2' => array(
        'font-size' => '26px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h3' => array(
        'font-size' => '22px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h3' => array(
        'font-size' => '22px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h4' => array(
        'font-size' => '20px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h5' => array(
        'font-size' => '18px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'h6' => array(
        'font-size' => '16px',
        'color' => '#000938',
        'font-weight' => '600',
    ),
    'content' => array(
        'font-size' => '16px',
        'color' => '#333',
        'font-weight' => '300',
    ),
    'a' => array(
        'color' => '#000938',
    ),
    'cpright' => array(
        'active' => '1',
        'background-color' => '#000938',
        'max-width' => '1170px',
        'padding-top' => '10px',
        'padding-right' => '0px',
        'padding-bottom' => '10px',
        'padding-left' => '0px',
        'p' => array(
            'font-size' => '14px',
            'color' => '#FFF',
            'font-weight' => '400',
        ),
        'text' => "&copy; 2020 Amna Theme",
    ),
    'custom' => array(
		'head_code' => '/* Your custom head code */',
		'footer_code' => '/* Your custom footer code */',
		'css' => '/* Add your custom css here without including <style> tag */',
		'js' => '/* Add your custom js here including <script> tag */',
	),
);
	return $my_options;
}

function amna_update_data() {
	add_option( 'amna_fields', amna_get_default_options() );
}

add_action( 'after_switch_theme', 'amna_maybe_reset_demo_nav_flag' );
/**
 * Allow demo navigation and footer widget setup on theme activation if not already configured.
 */
function amna_maybe_reset_demo_nav_flag() {
	if ( ! has_nav_menu( 'primary' ) && empty( wp_get_nav_menus() ) ) {
		delete_option( 'amna_demo_nav_imported' );
	}
	if ( ! amna_is_sidebar_active( 'sidebar-1' ) && ! amna_is_sidebar_active( 'sidebar-2' ) && ! amna_is_sidebar_active( 'sidebar-3' ) && ! amna_is_sidebar_active( 'sidebar-4' ) ) {
		delete_option( 'amna_demo_footer_imported' );
	}
	if ( ! amna_is_sidebar_active( 'sidebar' ) ) {
		delete_option( 'amna_demo_sidebar_imported' );
	}
}

add_action( 'init', 'amna_setup_demo_navigation', 20 );
/**
 * Automatically create and assign demo navigation (Home, About, Solutions, Services, Contact)
 * on theme install if no navigation menu is already configured.
 */
function amna_setup_demo_navigation() {
	if ( get_option( 'amna_demo_nav_imported' ) || has_nav_menu( 'primary' ) || ! empty( wp_get_nav_menus() ) ) {
		return;
	}

	$menu_name = 'Primary Menu';
	$menu_id   = wp_create_nav_menu( $menu_name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$demo_links = array(
		'Home'      => home_url( '/' ),
		'About'     => home_url( '/about/' ),
		'Solutions' => home_url( '/solutions/' ),
		'Services'  => home_url( '/services/' ),
		'Contact'   => home_url( '/contact/' ),
	);

	foreach ( $demo_links as $title => $url ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => $title,
				'menu-item-url'    => $url,
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
	}

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	$locations['mobile']  = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	update_option( 'amna_demo_nav_imported', '1' );
}

/**
 * Insert block widgets into specified sidebars without colliding with existing widget IDs.
 *
 * @param array $sidebar_map Associative array of sidebar_id => array of block content strings.
 */
function amna_insert_block_widgets( $sidebar_map ) {
	$blocks = get_option( 'widget_block', array() );
	if ( ! is_array( $blocks ) ) {
		$blocks = array();
	}

	$numeric_keys = array_filter( array_keys( $blocks ), 'is_int' );
	$next_id      = ! empty( $numeric_keys ) ? ( max( $numeric_keys ) + 1 ) : 2;

	$sidebars_widgets = get_option( 'sidebars_widgets', array() );
	if ( ! is_array( $sidebars_widgets ) ) {
		$sidebars_widgets = array();
	}

	foreach ( $sidebar_map as $sidebar_id => $contents ) {
		$sidebars_widgets[ $sidebar_id ] = array();
		foreach ( $contents as $content ) {
			$blocks[ $next_id ]                = array( 'content' => $content );
			$sidebars_widgets[ $sidebar_id ][] = 'block-' . $next_id;
			$next_id++;
		}
	}

	$blocks['_multiwidget'] = 1;
	update_option( 'widget_block', $blocks );
	update_option( 'sidebars_widgets', $sidebars_widgets );
}

add_action( 'init', 'amna_setup_demo_footer_widgets', 20 );
/**
 * Automatically populate Footer Widget 1-4 on theme install if all footer sidebars are empty.
 */
function amna_setup_demo_footer_widgets() {
	if (
		get_option( 'amna_demo_footer_imported' ) ||
		amna_is_sidebar_active( 'sidebar-1' ) ||
		amna_is_sidebar_active( 'sidebar-2' ) ||
		amna_is_sidebar_active( 'sidebar-3' ) ||
		amna_is_sidebar_active( 'sidebar-4' )
	) {
		return;
	}

	amna_insert_block_widgets(
		array(
			'sidebar-1' => array(
				'<!-- wp:search /-->',
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->',
			),
			'sidebar-2' => array(
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {"displayAvatar":false,"displayDate":false,"displayExcerpt":false} /--></div><!-- /wp:group -->',
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->',
			),
			'sidebar-3' => array(
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->',
			),
			'sidebar-4' => array(
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Contact</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Have questions or need support? Reach out to our team anytime.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact Us</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			),
		)
	);

	update_option( 'amna_demo_footer_imported', '1' );
}

add_action( 'init', 'amna_setup_demo_sidebar_widgets', 20 );
/**
 * Automatically populate the Blog Sidebar on theme install if it is empty.
 */
function amna_setup_demo_sidebar_widgets() {
	if ( get_option( 'amna_demo_sidebar_imported' ) || amna_is_sidebar_active( 'sidebar' ) ) {
		return;
	}

	amna_insert_block_widgets(
		array(
			'sidebar' => array(
				'<!-- wp:search /-->',
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /--></div><!-- /wp:group -->',
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true} /--></div><!-- /wp:group -->',
				'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Tags</h2><!-- /wp:heading --><!-- wp:tag-cloud /--></div><!-- /wp:group -->',
			),
		)
	);

	update_option( 'amna_demo_sidebar_imported', '1' );
}