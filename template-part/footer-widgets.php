<?php
/**
 * Displays the menus and widgets at the end of the main element.
 * Visually, this output is presented as part of the footer element.
 *
 * @package WordPress
 * @subpackage Amna
 * @since Amna 1.0
 */

if ( amna_is_sidebar_active( 'sidebar-1' ) || amna_is_sidebar_active( 'sidebar-2' ) || amna_is_sidebar_active( 'sidebar-3' ) || amna_is_sidebar_active( 'sidebar-4' ) ) : ?>
	<div class="site-width">
		<?php if ( amna_is_sidebar_active( 'sidebar-1' ) ) : ?>
			<div class="footer-widget">
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</div>
		<?php endif; ?>
		<?php if ( amna_is_sidebar_active( 'sidebar-2' ) ) : ?>
			<div class="footer-widget">
				<?php dynamic_sidebar( 'sidebar-2' ); ?>
			</div>
		<?php endif; ?>
		<?php if ( amna_is_sidebar_active( 'sidebar-3' ) ) : ?>
			<div class="footer-widget">
				<?php dynamic_sidebar( 'sidebar-3' ); ?>
			</div>
		<?php endif; ?>
		<?php if ( amna_is_sidebar_active( 'sidebar-4' ) ) : ?>
			<div class="footer-widget">
				<?php dynamic_sidebar( 'sidebar-4' ); ?>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
