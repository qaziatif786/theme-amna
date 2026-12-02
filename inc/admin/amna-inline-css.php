<?php
/**
 * Dynamic inline CSS generated from Amna Theme Options.
 *
 * @package Amna
 */

add_action( 'wp_enqueue_scripts', 'amna_custom_styling', 20 );

/**
 * Build a CSS rule block only from non-empty property declarations.
 *
 * @param string $selector     CSS selector.
 * @param array  $declarations Associative array of property => value.
 * @return string
 */
function amna_build_css_rule( $selector, $declarations ) {
	$lines = array();
	foreach ( $declarations as $prop => $val ) {
		if ( null === $val || '' === trim( (string) $val ) ) {
			continue;
		}
		$lines[] = "\t{$prop}: " . wp_strip_all_tags( (string) $val ) . ';';
	}
	if ( empty( $lines ) ) {
		return '';
	}
	return "{$selector} {\n" . implode( "\n", $lines ) . "\n}\n";
}

/**
 * Enqueue dynamic inline styles from theme options.
 */
function amna_custom_styling() {
	$options = get_option( 'amna_fields', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}

	$css = '';

	// Typography (only output when option values are non-empty so Elementor Global Styles are not overridden).
	foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
		$css .= amna_build_css_rule(
			$tag,
			array(
				'font-size'   => amna_get_option( $options, array( $tag, 'font-size' ) ),
				'color'       => amna_get_option( $options, array( $tag, 'color' ) ),
				'font-weight' => amna_get_option( $options, array( $tag, 'font-weight' ) ),
			)
		);
	}
	$css .= amna_build_css_rule(
		'body',
		array(
			'font-size' => amna_get_option( $options, array( 'content', 'font-size' ) ),
			'color'     => amna_get_option( $options, array( 'content', 'color' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'a',
		array(
			'color' => amna_get_option( $options, array( 'a', 'color' ) ),
		)
	);

	// Logo.
	$css .= amna_build_css_rule(
		'.header-logo img',
		array(
			'width'          => amna_get_option( $options, array( 'logo', 'width' ) ),
			'height'         => amna_get_option( $options, array( 'logo', 'height' ) ),
			'padding-top'    => amna_get_option( $options, array( 'logo', 'padding-top' ) ),
			'padding-right'  => amna_get_option( $options, array( 'logo', 'padding-right' ) ),
			'padding-bottom' => amna_get_option( $options, array( 'logo', 'padding-bottom' ) ),
			'padding-left'   => amna_get_option( $options, array( 'logo', 'padding-left' ) ),
		)
	);

	// Topbar.
	$css .= amna_build_css_rule(
		'.topbar',
		array(
			'background-color' => amna_get_option( $options, array( 'topbar', 'background-color' ) ),
			'color'            => amna_get_option( $options, array( 'topbar', 'color' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.topbar .site-width',
		array(
			'max-width' => amna_get_option( $options, array( 'topbar', 'max-width' ) ),
		)
	);

	// General.
	$css .= amna_build_css_rule(
		'.site-width',
		array(
			'max-width' => amna_get_option( $options, array( 'site-width' ) ),
		)
	);

	// Header.
	$headerbg = amna_get_option( $options, array( 'header', 'background-color' ) );
	$css     .= amna_build_css_rule(
		'#site-header',
		array(
			'background-color' => $headerbg,
			'padding-top'      => amna_get_option( $options, array( 'header', 'padding-top' ) ),
			'padding-right'    => amna_get_option( $options, array( 'header', 'padding-right' ) ),
			'padding-bottom'   => amna_get_option( $options, array( 'header', 'padding-bottom' ) ),
			'padding-left'     => amna_get_option( $options, array( 'header', 'padding-left' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'#site-header .site-width',
		array(
			'max-width' => amna_get_option( $options, array( 'header', 'max-width' ) ),
		)
	);

	// Navigation.
	$navmenucolor = amna_get_option( $options, array( 'nav', 'menu', 'color' ) );
	$navsmcolor   = amna_get_option( $options, array( 'nav', 'sub-menu', 'color' ) );
	$navsmhc      = amna_get_option( $options, array( 'nav', 'sub-menu', 'hover-color' ) );

	$css .= amna_build_css_rule(
		'.primary-menu li > a',
		array(
			'font-size'      => amna_get_option( $options, array( 'nav', 'menu', 'font-size' ) ),
			'color'          => $navmenucolor,
			'font-weight'    => amna_get_option( $options, array( 'nav', 'menu', 'font-weight' ) ),
			'line-height'    => amna_get_option( $options, array( 'nav', 'menu', 'line-height' ) ),
			'text-transform' => amna_get_option( $options, array( 'nav', 'menu', 'text-transform' ) ),
		)
	);

	$desktop_nav = '';
	$desktop_nav .= amna_build_css_rule(
		'nav',
		array(
			'padding-top'    => amna_get_option( $options, array( 'nav', 'padding-top' ) ),
			'padding-right'  => amna_get_option( $options, array( 'nav', 'padding-right' ) ),
			'padding-bottom' => amna_get_option( $options, array( 'nav', 'padding-bottom' ) ),
			'padding-left'   => amna_get_option( $options, array( 'nav', 'padding-left' ) ),
			'background'     => amna_get_option( $options, array( 'nav', 'background' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.primary-menu > li',
		array(
			'padding-right' => amna_get_option( $options, array( 'nav', 'menu', 'padding-right' ) ),
			'padding-left'  => amna_get_option( $options, array( 'nav', 'menu', 'padding-left' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.primary-menu > li:hover',
		array(
			'background' => amna_get_option( $options, array( 'nav', 'menu', 'hover-background-color' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.primary-menu > li:hover > a',
		array(
			'color'       => amna_get_option( $options, array( 'nav', 'menu', 'hover-color' ) ),
			'font-weight' => amna_get_option( $options, array( 'nav', 'menu', 'hover-font-weight' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.primary-menu > .current-menu-item',
		array(
			'background-color' => amna_get_option( $options, array( 'nav', 'menu', 'active', 'background-color' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.primary-menu > .current-menu-item a',
		array(
			'color'       => amna_get_option( $options, array( 'nav', 'menu', 'active', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'nav', 'menu', 'active', 'font-weight' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu li',
		array(
			'padding-top'      => amna_get_option( $options, array( 'nav', 'sub-menu', 'padding-top' ) ),
			'padding-right'    => amna_get_option( $options, array( 'nav', 'sub-menu', 'padding-right' ) ),
			'padding-bottom'   => amna_get_option( $options, array( 'nav', 'sub-menu', 'padding-bottom' ) ),
			'padding-left'     => amna_get_option( $options, array( 'nav', 'sub-menu', 'padding-left' ) ),
			'background-color' => amna_get_option( $options, array( 'nav', 'sub-menu', 'background-color' ) ),
			'line-height'      => amna_get_option( $options, array( 'nav', 'sub-menu', 'line-height' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu li a',
		array(
			'font-size'   => amna_get_option( $options, array( 'nav', 'sub-menu', 'font-size' ) ),
			'color'       => $navsmcolor,
			'font-weight' => amna_get_option( $options, array( 'nav', 'sub-menu', 'font-weight' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu li:hover',
		array(
			'background-color' => amna_get_option( $options, array( 'nav', 'sub-menu', 'background-hover-color' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu li:hover > a',
		array(
			'color'       => $navsmhc,
			'font-weight' => amna_get_option( $options, array( 'nav', 'sub-menu', 'hover-font-weight' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu .current-menu-item',
		array(
			'background' => amna_get_option( $options, array( 'nav', 'sub-menu', 'active', 'background-color' ) ),
		)
	);
	$desktop_nav .= amna_build_css_rule(
		'.sub-menu .current-menu-item a',
		array(
			'color'       => amna_get_option( $options, array( 'nav', 'sub-menu', 'active', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'nav', 'sub-menu', 'active', 'font-weight' ) ),
		)
	);
	if ( '' !== trim( (string) $navmenucolor ) ) {
		$desktop_nav .= ".menu-item-has-children:after { border-top: 5px solid {$navmenucolor}; }\n";
	}
	if ( '' !== trim( (string) $navsmcolor ) ) {
		$desktop_nav .= ".sub-menu .menu-item-has-children:after { border-top: 5px solid {$navsmcolor}; }\n";
	}
	if ( '' !== trim( (string) $navsmhc ) ) {
		$desktop_nav .= ".sub-menu .menu-item-has-children:hover:after { border-top: 5px solid {$navsmhc}; }\n";
	}
	if ( '' !== $desktop_nav ) {
		$css .= "@media screen and (min-width: 768px) {\n{$desktop_nav}}\n";
	}

	$mobile_nav = '';
	$mob_toggle_color = amna_get_option( $options, array( 'nav', 'mobile', 'toggle-color' ), $navmenucolor );
	$mob_bg           = amna_get_option( $options, array( 'nav', 'mobile', 'background-color' ), $headerbg );
	$mob_close_color  = amna_get_option( $options, array( 'nav', 'mobile', 'close-color' ) );
	$mob_link_color   = amna_get_option( $options, array( 'nav', 'mobile', 'color' ), $navmenucolor );
	$mob_border_color = amna_get_option( $options, array( 'nav', 'mobile', 'border-color' ) );
	$mob_sub_bg       = amna_get_option( $options, array( 'nav', 'mobile', 'submenu-toggle-bg' ) );
	$mob_sub_color    = amna_get_option( $options, array( 'nav', 'mobile', 'submenu-toggle-color' ) );

	$mobile_nav .= amna_build_css_rule( '.mmbar', array( 'background' => $mob_toggle_color ) );
	$mobile_nav .= amna_build_css_rule( '.mobile-nav', array( 'background-color' => $mob_bg ) );
	$mobile_nav .= amna_build_css_rule( '.menu-close', array( 'color' => $mob_close_color ) );
	$mobile_nav .= amna_build_css_rule(
		'.mobile-menu li a',
		array(
			'color'               => $mob_link_color,
			'font-size'           => amna_get_option( $options, array( 'nav', 'mobile', 'font-size' ) ),
			'font-weight'         => amna_get_option( $options, array( 'nav', 'mobile', 'font-weight' ) ),
			'line-height'         => amna_get_option( $options, array( 'nav', 'mobile', 'line-height' ) ),
			'text-transform'      => amna_get_option( $options, array( 'nav', 'mobile', 'text-transform' ) ),
			'padding-top'         => amna_get_option( $options, array( 'nav', 'mobile', 'padding-top' ) ),
			'padding-right'       => amna_get_option( $options, array( 'nav', 'mobile', 'padding-right' ) ),
			'padding-bottom'      => amna_get_option( $options, array( 'nav', 'mobile', 'padding-bottom' ) ),
			'padding-left'        => amna_get_option( $options, array( 'nav', 'mobile', 'padding-left' ) ),
			'border-bottom-color' => $mob_border_color,
		)
	);
	$mobile_nav .= amna_build_css_rule(
		'.mobile-menu li a:hover',
		array(
			'color' => amna_get_option( $options, array( 'nav', 'mobile', 'hover-color' ) ),
		)
	);
	$mobile_nav .= amna_build_css_rule(
		'.mobile-menu .current-menu-item > a',
		array(
			'color' => amna_get_option( $options, array( 'nav', 'mobile', 'active-color' ) ),
		)
	);
	$mobile_nav .= amna_build_css_rule( '.submenu-toggle', array( 'background' => $mob_sub_bg ) );
	$mobile_nav .= amna_build_css_rule( '.submenu-toggle:before', array( 'color' => $mob_sub_color ) );

	if ( '' !== $mobile_nav ) {
		$css .= "@media screen and (max-width: 767.98px) {\n{$mobile_nav}}\n";
	}

	// Footer.
	$fpc  = amna_get_option( $options, array( 'footer', 'p', 'color' ) );
	$css .= amna_build_css_rule(
		'footer',
		array(
			'background-color' => amna_get_option( $options, array( 'footer', 'background-color' ) ),
			'padding-top'      => amna_get_option( $options, array( 'footer', 'padding-top' ) ),
			'padding-right'    => amna_get_option( $options, array( 'footer', 'padding-right' ) ),
			'padding-bottom'   => amna_get_option( $options, array( 'footer', 'padding-bottom' ) ),
			'padding-left'     => amna_get_option( $options, array( 'footer', 'padding-left' ) ),
			'color'            => $fpc,
		)
	);
	$css .= amna_build_css_rule(
		'footer .site-width',
		array(
			'max-width' => amna_get_option( $options, array( 'footer', 'max-width' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'footer heading, footer h1, footer h2, footer h3',
		array(
			'font-size' => amna_get_option( $options, array( 'footer', 'heading', 'font-size' ) ),
			'color'     => amna_get_option( $options, array( 'footer', 'heading', 'color' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'footer p',
		array(
			'font-size' => amna_get_option( $options, array( 'footer', 'p', 'font-size' ) ),
			'color'     => $fpc,
		)
	);
	$css .= amna_build_css_rule(
		'footer a',
		array(
			'font-size' => amna_get_option( $options, array( 'footer', 'a', 'font-size' ) ),
			'color'     => amna_get_option( $options, array( 'footer', 'a', 'color' ) ),
		)
	);

	// Blog.
	$css .= amna_build_css_rule(
		'.blog .title-header',
		array(
			'background-color' => amna_get_option( $options, array( 'blog', 'header', 'background-color' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.blog .site-content .heading',
		array(
			'font-size'   => amna_get_option( $options, array( 'blog', 'title', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'blog', 'title', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'blog', 'title', 'font-weight' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.blog .post-content',
		array(
			'font-size'   => amna_get_option( $options, array( 'blog', 'p', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'blog', 'p', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'blog', 'p', 'font-weight' ) ),
			'line-height' => amna_get_option( $options, array( 'blog', 'p', 'line-height' ) ),
		)
	);

	// Single.
	$css .= amna_build_css_rule(
		'.single .title-header',
		array(
			'background-color' => amna_get_option( $options, array( 'single', 'header', 'background-color' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.single .site-content .heading',
		array(
			'font-size'   => amna_get_option( $options, array( 'single', 'title', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'single', 'title', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'single', 'title', 'font-weight' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.single .post-content',
		array(
			'font-size'   => amna_get_option( $options, array( 'single', 'content', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'single', 'content', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'single', 'content', 'font-weight' ) ),
			'line-height' => amna_get_option( $options, array( 'single', 'content', 'line-height' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'.single .site-content a',
		array(
			'font-size'   => amna_get_option( $options, array( 'single', 'a', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'single', 'a', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'single', 'a', 'font-weight' ) ),
			'line-height' => amna_get_option( $options, array( 'single', 'a', 'line-height' ) ),
		)
	);

	// Copyright.
	$css .= amna_build_css_rule(
		'#footer-credit',
		array(
			'background-color' => amna_get_option( $options, array( 'cpright', 'background-color' ) ),
			'padding-top'      => amna_get_option( $options, array( 'cpright', 'padding-top' ) ),
			'padding-right'    => amna_get_option( $options, array( 'cpright', 'padding-right' ) ),
			'padding-bottom'   => amna_get_option( $options, array( 'cpright', 'padding-bottom' ) ),
			'padding-left'     => amna_get_option( $options, array( 'cpright', 'padding-left' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'#footer-credit .site-width',
		array(
			'max-width' => amna_get_option( $options, array( 'cpright', 'max-width' ) ),
		)
	);
	$css .= amna_build_css_rule(
		'#footer-credit p',
		array(
			'font-size'   => amna_get_option( $options, array( 'cpright', 'p', 'font-size' ) ),
			'color'       => amna_get_option( $options, array( 'cpright', 'p', 'color' ) ),
			'font-weight' => amna_get_option( $options, array( 'cpright', 'p', 'font-weight' ) ),
		)
	);

	$custom_css = amna_get_option( $options, array( 'custom', 'css' ) );
	if ( '' !== trim( (string) $custom_css ) ) {
		$css .= "\n" . $custom_css;
	}

	if ( '' !== trim( $css ) ) {
		wp_add_inline_style( 'amna-style', $css );
	}
}
