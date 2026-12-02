<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_opt = function( $keys, $default = '' ) use ( $options ) {
	return amna_get_option( $options, array_merge( array( 'nav' ), $keys ), $default );
};
?>
<div class="psection">

	<div class="amna-section-heading">
		<h3>1. Navigation Bar (Outer Container)</h3>
		<p>Controls the overall spacing and background color of the main navigation bar.</p>
	</div>

	<div class="psection-field">
		<div class="label">Navigation Bar Padding
			<span>Inner spacing around the entire menu bar (e.g. <code>0px</code> or <code>10px</code>)</span>
		</div>
		<div class="fields">
			<span><input type="text" name="amna_fields[nav][padding-top]" value="<?php echo esc_attr( $nav_opt( array( 'padding-top' ) ) ); ?>" placeholder="0px">Top</span>
			<span><input type="text" name="amna_fields[nav][padding-right]" value="<?php echo esc_attr( $nav_opt( array( 'padding-right' ) ) ); ?>" placeholder="0px">Right</span>
			<span><input type="text" name="amna_fields[nav][padding-bottom]" value="<?php echo esc_attr( $nav_opt( array( 'padding-bottom' ) ) ); ?>" placeholder="0px">Bottom</span>
			<span><input type="text" name="amna_fields[nav][padding-left]" value="<?php echo esc_attr( $nav_opt( array( 'padding-left' ) ) ); ?>" placeholder="0px">Left</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Navigation Bar Background
			<span>Background color behind the entire navigation bar</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][background]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'background' ) ) ); ?>"/>Background Color</span>
		</div>
	</div>

	<div class="amna-section-heading">
		<h3>2. Main Menu Items (Top-Level Links)</h3>
		<p>Applies to top-level links such as Home, About, Solutions, Services, and Contact.</p>
	</div>

	<div class="psection-field">
		<div class="label">Menu Item Spacing
			<span>Horizontal padding on the left and right of each top-level link</span>
		</div>
		<div class="fields">
			<span><input type="text" name="amna_fields[nav][menu][padding-left]" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'padding-left' ) ) ); ?>" placeholder="0px">Left</span>
			<span><input type="text" name="amna_fields[nav][menu][padding-right]" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'padding-right' ) ) ); ?>" placeholder="0px">Right</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Main Menu Font Style
			<span>Default typography for top-level navigation links</span>
		</div>
		<div class="fields">
			<span><input name="amna_fields[nav][menu][font-size]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'font-size' ) ) ); ?>" placeholder="13px"/>Font Size</span>
			<span><input class="color-picker" name="amna_fields[nav][menu][color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'color' ) ) ); ?>"/>Font Color</span>
			<span><input name="amna_fields[nav][menu][font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'font-weight' ) ) ); ?>" placeholder="600"/>Font Weight</span>
			<span><input name="amna_fields[nav][menu][line-height]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'line-height' ) ) ); ?>" placeholder="1.5"/>Line Height</span>
			<?php $nav_transform = $nav_opt( array( 'menu', 'text-transform' ), 'none' ); ?>
			<span>
				<select name="amna_fields[nav][menu][text-transform]">
					<?php foreach ( array( 'none' => 'None', 'uppercase' => 'Uppercase', 'lowercase' => 'Lowercase', 'capitalize' => 'Capitalize' ) as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"<?php selected( $nav_transform, $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				Text Transform
			</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Main Menu Hover Text
			<span>Text color and weight when hovering over a top-level link</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][menu][hover-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'hover-color' ) ) ); ?>"/>Hover Font Color</span>
			<span><input name="amna_fields[nav][menu][hover-font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'hover-font-weight' ) ) ); ?>" placeholder="600"/>Hover Font Weight</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Main Menu Hover Background
			<span>Background color when hovering over a top-level link (leave blank or <code>transparent</code> for none)</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][menu][hover-background-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'hover-background-color' ) ) ); ?>"/>Hover Background</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Active Menu Text
			<span>Text color and weight for the currently active page link</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][menu][active][color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'active', 'color' ) ) ); ?>"/>Active Font Color</span>
			<span><input name="amna_fields[nav][menu][active][font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'active', 'font-weight' ) ) ); ?>" placeholder="600"/>Active Font Weight</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Active Menu Background
			<span>Background color for the currently active page link (leave blank or <code>transparent</code> for none)</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][menu][active][background-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'menu', 'active', 'background-color' ) ) ); ?>"/>Active Background</span>
		</div>
	</div>

	<div class="amna-section-heading">
		<h3>3. Dropdown Sub-Menu Items</h3>
		<p>Applies to child items inside dropdown menus.</p>
	</div>

	<div class="psection-field">
		<div class="label">Dropdown Item Padding
			<span>Inner padding for each item inside a dropdown menu</span>
		</div>
		<div class="fields">
			<span><input type="text" name="amna_fields[nav][sub-menu][padding-top]" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'padding-top' ) ) ); ?>" placeholder="0px">Top</span>
			<span><input type="text" name="amna_fields[nav][sub-menu][padding-right]" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'padding-right' ) ) ); ?>" placeholder="0px">Right</span>
			<span><input type="text" name="amna_fields[nav][sub-menu][padding-bottom]" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'padding-bottom' ) ) ); ?>" placeholder="0px">Bottom</span>
			<span><input type="text" name="amna_fields[nav][sub-menu][padding-left]" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'padding-left' ) ) ); ?>" placeholder="0px">Left</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Dropdown Background
			<span>Default background color for dropdown menu items</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][background-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'background-color' ) ) ); ?>"/>Background Color</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Dropdown Hover Background
			<span>Background color when hovering over a dropdown item</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][background-hover-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'background-hover-color' ) ) ); ?>"/>Hover Background</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Dropdown Font Style
			<span>Default typography for dropdown menu items</span>
		</div>
		<div class="fields">
			<span><input name="amna_fields[nav][sub-menu][font-size]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'font-size' ) ) ); ?>" placeholder="13px"/>Font Size</span>
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'color' ) ) ); ?>"/>Font Color</span>
			<span><input name="amna_fields[nav][sub-menu][font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'font-weight' ) ) ); ?>" placeholder="400"/>Font Weight</span>
			<span><input name="amna_fields[nav][sub-menu][line-height]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'line-height' ) ) ); ?>" placeholder="1.5"/>Line Height</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Dropdown Hover Text
			<span>Text color and weight when hovering over a dropdown item</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][hover-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'hover-color' ) ) ); ?>"/>Hover Font Color</span>
			<span><input name="amna_fields[nav][sub-menu][hover-font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'hover-font-weight' ) ) ); ?>" placeholder="600"/>Hover Font Weight</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Active Dropdown Text
			<span>Text color and weight for an active page inside a dropdown</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][active][color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'active', 'color' ) ) ); ?>"/>Active Font Color</span>
			<span><input name="amna_fields[nav][sub-menu][active][font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'active', 'font-weight' ) ) ); ?>" placeholder="600"/>Active Font Weight</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Active Dropdown Background
			<span>Background color for an active page inside a dropdown</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][sub-menu][active][background-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'sub-menu', 'active', 'background-color' ) ) ); ?>"/>Active Background</span>
		</div>
	</div>

	<div class="amna-section-heading">
		<h3>4. Mobile Navigation (Drawer &amp; Toggle)</h3>
		<p>Controls the hamburger icon, slide-out mobile drawer, close button, and mobile menu links (screens &le; 767px).</p>
	</div>

	<div class="psection-field">
		<div class="label">Mobile Menu Background
			<span>Background color of the slide-out mobile navigation drawer</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][mobile][background-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'background-color' ) ) ); ?>"/>Background Color</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Hamburger &amp; Close Icon Colors
			<span>Colors for the mobile menu open (&#9776;) and close (&times;) buttons</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][mobile][toggle-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'toggle-color' ) ) ); ?>"/>Hamburger Icon Color</span>
			<span><input class="color-picker" name="amna_fields[nav][mobile][close-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'close-color' ) ) ); ?>"/>Close (&times;) Color</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Mobile Menu Font Style
			<span>Typography for links inside the mobile slide-out drawer</span>
		</div>
		<div class="fields">
			<span><input name="amna_fields[nav][mobile][font-size]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'font-size' ) ) ); ?>" placeholder="15px"/>Font Size</span>
			<span><input class="color-picker" name="amna_fields[nav][mobile][color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'color' ) ) ); ?>"/>Font Color</span>
			<span><input name="amna_fields[nav][mobile][font-weight]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'font-weight' ) ) ); ?>" placeholder="500"/>Font Weight</span>
			<span><input name="amna_fields[nav][mobile][line-height]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'line-height' ) ) ); ?>" placeholder="1.5"/>Line Height</span>
			<?php $mob_transform = $nav_opt( array( 'mobile', 'text-transform' ), 'none' ); ?>
			<span>
				<select name="amna_fields[nav][mobile][text-transform]">
					<?php foreach ( array( 'none' => 'None', 'uppercase' => 'Uppercase', 'lowercase' => 'Lowercase', 'capitalize' => 'Capitalize' ) as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"<?php selected( $mob_transform, $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				Text Transform
			</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Mobile Menu Item Padding
			<span>Inner spacing for each link inside the mobile drawer</span>
		</div>
		<div class="fields">
			<span><input type="text" name="amna_fields[nav][mobile][padding-top]" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'padding-top' ) ) ); ?>" placeholder="12px">Top</span>
			<span><input type="text" name="amna_fields[nav][mobile][padding-right]" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'padding-right' ) ) ); ?>" placeholder="20px">Right</span>
			<span><input type="text" name="amna_fields[nav][mobile][padding-bottom]" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'padding-bottom' ) ) ); ?>" placeholder="12px">Bottom</span>
			<span><input type="text" name="amna_fields[nav][mobile][padding-left]" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'padding-left' ) ) ); ?>" placeholder="20px">Left</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Mobile Hover, Active &amp; Border
			<span>Hover/active link colors and bottom divider color for mobile menu items</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][mobile][hover-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'hover-color' ) ) ); ?>"/>Hover Text Color</span>
			<span><input class="color-picker" name="amna_fields[nav][mobile][active-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'active-color' ) ) ); ?>"/>Active Text Color</span>
			<span><input class="color-picker" name="amna_fields[nav][mobile][border-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'border-color' ) ) ); ?>"/>Item Border Color</span>
		</div>
	</div>

	<div class="psection-field">
		<div class="label">Mobile Sub-Menu Toggle (+)
			<span>Colors for the expand/collapse (+) button on mobile parent items</span>
		</div>
		<div class="fields">
			<span><input class="color-picker" name="amna_fields[nav][mobile][submenu-toggle-bg]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'submenu-toggle-bg' ) ) ); ?>"/>Toggle Background</span>
			<span><input class="color-picker" name="amna_fields[nav][mobile][submenu-toggle-color]" type="text" value="<?php echo esc_attr( $nav_opt( array( 'mobile', 'submenu-toggle-color' ) ) ); ?>"/>Toggle Icon Color</span>
		</div>
	</div>

</div>
