<?php 
$has_sidebar_top_left = is_active_sidebar( 'top-left' );
$has_sidebar_top_right = is_active_sidebar( 'top-right' );
?>
<?php if ( amna_is_sidebar_active('top-left') ||  amna_is_sidebar_active('top-right') ) { ?>
	<div class="header-top">
		<div class="">
			<?php if (amna_is_sidebar_active('top-left')) {
				dynamic_sidebar('top-left');
			} ?>
		</div>
		<div class="">
			<?php if (amna_is_sidebar_active('top-right')) {
				dynamic_sidebar('top-right');
			} ?>
		</div>
	</div>
<?php } ?>
<header id="site-header" class="header-footer-group header-v1" role="banner">
	<div class="site-width">
	    <div class="header-logo">
	        <?php amana_header_logo(); ?>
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
	</div>
</header>		
<div id="mobile-nav-drawer" class="mobile-nav" aria-hidden="true"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class'=>'mobile-menu','container_class' => 'mobile-menu-container' ) ); ?></div>