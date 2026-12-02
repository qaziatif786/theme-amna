<?php 
$has_sidebar_top_left = is_active_sidebar( 'top-left' );
$has_sidebar_top_right = is_active_sidebar( 'top-right' );
?>
<header id="site-header" class="header-footer-group header-v2" role="banner">
	<div class="site-width">
		<div class="header-widget-left">
			<?php if (amna_is_sidebar_active('top-left')) {
				dynamic_sidebar('top-left');
			} ?>
		</div>
	    <div class="header-logo">
	        <?php amana_header_logo(); ?>
	    </div>
		
		<div class="header-widget-right">
			<?php if (amna_is_sidebar_active('top-right')) {
				dynamic_sidebar('top-right');
			} ?>
		</div>
	</div>
	<nav>
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class'=>'primary-menu','container_class' => 'main-menu-container' ) ); ?>
		<button type="button" class="toggle-menu" aria-label="<?php esc_attr_e( 'Open menu', 'amna' ); ?>" aria-expanded="false" aria-controls="mobile-nav-drawer">
			<span class="toggle-icon">
				<span class="mmbar bar1"></span>
				<span class="mmbar bar2"></span>
				<span class="mmbar bar3"></span>
			</span>
		</button>
    </nav>
</header>		
<div id="mobile-nav-drawer" class="mobile-nav" aria-hidden="true"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class'=>'mobile-menu','container_class' => 'mobile-menu-container' ) ); ?></div>