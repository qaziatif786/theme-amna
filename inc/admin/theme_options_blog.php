<div class="psection">
	<div class="psection-field">
	    <div class="label">Blog Layout
                <span>Select blog layout</span>
        </div>
        <div class="fields">
    		<input class="check-img" id="b1c" type="radio" name="amna_fields[blog][layout]" value="1" <?php checked( '1', $options['blog']['layout'] ); ?> /> <label for="b1c"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/1c.png' ?>" /></label>
    		<input class="check-img" id="b1cl" type="radio" name="amna_fields[blog][layout]" value="2" <?php checked( '2', $options['blog']['layout'] ); ?> /> <label for="b1cl"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/2cl.png' ?>" /></label>
    		<input class="check-img" id="b1cr" type="radio" name="amna_fields[blog][layout]" value="3" <?php checked( '3', $options['blog']['layout'] ); ?> /> <label for="b1cr"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/2cr.png' ?>" /></label>
    	</div>
	</div>

	<div class="psection-field">
	    <div class="label">Select sidebar
                <span>Select blog sidebar</span>
        </div>
        <div class="fields">
    		<select name="amna_fields[blog][sidebar]">
    		<?php foreach ( $GLOBALS['wp_registered_sidebars'] as $sidebar ) { ?>
    			<?php $sidebar_id = ucwords( $sidebar['id'] ) ?>
    			<?php $blog_sidebar = $options['blog']['sidebar']; ?>
    			<option value="<?php echo ucwords( $sidebar['id'] ); ?>" <?php selected($blog_sidebar, $sidebar_id) ?> >
    					<?php echo ucwords( $sidebar['name'] ); ?>
    			</option>
    		<?php } ?>
    		</select>
    	</div>
	</div>

	<div class="psection-field">
	    <div class="label">Blog header
                <span>Activate/Deactivate blog header</span>
        </div>
        <div class="fields">
		    <input type="checkbox" class="checkbox-ui" id="blog-header" name="amna_fields[blog][header][active]" value="1" <?php checked( '1', $options['blog']['header']['active'] ); ?> /><label for="blog-header">Activate</label>
		</div>
	</div>
	<div class="psection-field">
	    <div class="label">Header background
                <span>Select blog header background color</span>
        </div>
        <div class="fields">
			<?php echo '<span><input class="color-picker" name="amna_fields[blog][header][background-color]" type="text" value="' . $options['blog']['header']['background-color'].'"/>Header Background Color</span>'; ?>
	    </div>
	</div>
	
	<div class="psection-field">
	    <div class="label">Featured Image
                <span>Select featured image postition</span>
        </div>
        <div class="fields">
    		<input id="nfi" class="radio-ui ui-button" type="radio" name="amna_fields[blog][featured_img]" value="0" <?php checked( '0', $options['blog']['featured_img'] ); ?> /><label for="nfi"> Hide</label>
    		<input id="at" class="radio-ui ui-button" type="radio" name="amna_fields[blog][featured_img]" value="1" <?php checked( '1', $options['blog']['featured_img'] ); ?> /><label for="at" >Above Title</label>
    		<input id="bt" class="radio-ui ui-button" type="radio" name="amna_fields[blog][featured_img]" value="2" <?php checked( '2', $options['blog']['featured_img'] ); ?> /><label for="bt" >Below Title</label>
    	</div>
	</div>

	<div class="psection-field">
	    <div class="label">Heading font
                <span>Change blog heading font size, color and weight </span>
        </div>
        <div class="fields">
    		<?php
    			echo '<span><input class="" name="amna_fields[blog][title][font-size]" type="text" value="'.$options['blog']['title']['font-size'].'" placeholder="13px"/>Font Size</span>';
    			echo '<span><input class="color-picker" name="amna_fields[blog][title][color]" type="text" value="'.$options['blog']['title']['color'].'"/>Font Color</span>';
    			echo '<span><input name="amna_fields[blog][title][font-weight]" type="text" value="'.$options['blog']['title']['font-weight'].'" placeholder="300"/>Font Weight</span>';
    		?>
    	</div>
	</div>
	
	<div class="psection-field">
	    <div class="label">Text font
                <span>Change blog text font size, color and weight</span>
        </div>
        <div class="fields">
    		<?php
    			echo '<span><input class="" name="amna_fields[blog][p][font-size]" type="text" value="'.$options['blog']['p']['font-size'].'" placeholder="13px"/>Font Size</span>';
    			echo '<span><input class="color-picker" name="amna_fields[blog][p][color]" type="text" value="'.$options['blog']['p']['color'].'"/>Font Color</span>';
    			echo '<span><input name="amna_fields[blog][p][font-weight]" type="text" value="'.$options['blog']['p']['font-weight'].'" placeholder="300"/>Font Weight</span>';
    			echo '<span><input name="amna_fields[blog][p][line-height]" type="text" value="'.$options['blog']['p']['line-height'].'" placeholder="1.5"/>line height</span>';
    		?>
    	</div>
	</div>

	<div class="psection-field">
	    <div class="label">Excerpt
                <span>Chanege blog excerpts default lenght and read more text</span>
        </div>
        <div class="fields">
    		<?php 
    		echo '<span><input class="" name="amna_fields[blog][excerpt][lenght]" type="text" value="'.$options['blog']['excerpt']['lenght'].'" placeholder="300">Text Length</span>';
    		echo '<span><input  class="" name="amna_fields[blog][excerpt][read_more]" type="text" value="'.$options['blog']['excerpt']['read_more'].'" placeholder="Read More">Read more text </span>';
    		?>
    	</div>
	</div>
</div>
