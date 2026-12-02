<div class="psection">
	<div class="psection-field">
	    <div class="label">Single Layout
            <span>Select single blog post layout</span>
        </div>
        <div class="fields">
    		<input class="check-img" id="s1c" type="radio" name="amna_fields[single][layout]" value="1" <?php checked( '1', $options['single']['layout'] ); ?> /> <label for="s1c"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/1c.png' ?>" /></label>
    		<input class="check-img" id="s1cl" type="radio" name="amna_fields[single][layout]" value="2" <?php checked( '2', $options['single']['layout'] ); ?> /> <label for="s1cl"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/2cl.png' ?>" /></label>
    		<input class="check-img" id="s1cr" type="radio" name="amna_fields[single][layout]" value="3" <?php checked( '3', $options['single']['layout'] ); ?> /> <label for="s1cr"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/2cr.png' ?>" /></label>
        </div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Sidebar
                <span>Select single blog post sidebar</span>
        </div>
        <div class="fields">
			<select name="amna_fields[single][sidebar]">
				<option>Select Sidebar</option>
				<?php foreach ( $GLOBALS['wp_registered_sidebars'] as $sidebar ) { ?>
					<?php $sidebar_id = ucwords( $sidebar['id'] ) ?>
					 <option value="<?php echo ucwords( $sidebar['id'] ); ?>" <?php selected(($options['single']['sidebar'] ), $sidebar_id) ?> >
							  <?php echo ucwords( $sidebar['name'] ); ?>
					 </option>
				<?php } ?>
			</select>
	    </div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Single header
                <span>Activate/Deactivate single blog post header</span>
        </div>
        <div class="fields">
			<input type="checkbox" class="checkbox-ui" id="single-header" name="amna_fields[single][header][active]" value="1" <?php checked( '1', $options['single']['header']['active'] ); ?> /><label for="single-header">Activate</label>
	    </div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Header background
                <span>Change single blog post header background color</span>
        </div>
        <div class="fields">
			<?php echo '<label><input class="color-picker" name="amna_fields[single][header][background-color]" type="text" value="' . $options['single']['header']['background-color'].'"/><p>Header Background Color</p></label>'; ?>
	    </div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Featured Image
                <span>Select featured Image position on single blog page </span>
        </div>
        <div class="fields">
			<input id="fhide" class="radio-ui ui-button" type="radio" name="amna_fields[single][featured_img]" value="0" <?php checked( '0', $options['single']['featured_img'] ); ?> /><label for="fhide"> Hide</label>
			<input id="fat" class="radio-ui ui-button" type="radio" name="amna_fields[single][featured_img]" value="1" <?php checked( '1', $options['single']['featured_img'] ); ?> /><label for="fat" >Above Title</label>
			<input id="fbt" class="radio-ui ui-button" type="radio" name="amna_fields[single][featured_img]" value="2" <?php checked( '2', $options['single']['featured_img'] ); ?> /><label for="fbt" >Below Title</label>
	    </div>	
	</div>
		
	<div class="psection-field">
	    <div class="label">Heading font
                <span>Change single blog post heading font size, color and weight</span>
        </div>
        <div class="fields">
			<div class="display-flex"> 
				<?php echo '<label><input class="" name="amna_fields[single][title][font-size]" type="text" value="'.$options['single']['title']['font-size'].'" placeholder="13px"/><p>Font Size</p></label>';
				echo '<label><input class="color-picker" name="amna_fields[single][title][color]" type="text" value="'.$options['single']['title']['color'].'"/><p>Font Color</p></label>';
				echo '<label><input name="amna_fields[single][title][font-weight]" type="text" value="'.$options['single']['title']['font-weight'].'" placeholder="300"/><p>Font Weight</p></label>';
				echo '<label><input name="amna_fields[single][title][line-height]" type="text" value="'.$options['single']['title']['line-height'].'" placeholder="1.5"/><p>Line Height</p></label>';
				?>
			</div>
		</div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Text font
                <span>Change single blog post text font size, color and weight</span>
        </div>
        <div class="fields">
			<div class="display-flex">
				<?php echo '<label><input class="" name="amna_fields[single][content][font-size]" type="text" value="'.$options['single']['content']['font-size'].'" placeholder="13px"/><p>Font Size</p></label>';
				echo '<label><input class="color-picker" name="amna_fields[single][content][color]" type="text" value="'.$options['single']['content']['color'].'"/><p>Font Color</p></label>';
				echo '<label><input name="amna_fields[single][content][font-weight]" type="text" value="'.$options['single']['content']['font-weight'].'" placeholder="300"/><p>Font Weight</p></label>';
				echo '<label><input name="amna_fields[single][content][line-height]" type="text" value="'.$options['single']['content']['line-height'].'" placeholder="1.5"/><p>Line Height</p>';
				?>
			</div>
		</div>
	</div>

	<div class="psection-field">
	    <div class="label">Link font
                <span>Change single blog post link font size, color and weight</span>
        </div>
        <div class="fields">
			<div class="display-flex">
				<?php echo '<label><input class="" name="amna_fields[single][a][font-size]" type="text" value="'.$options['single']['a']['font-size'].'" placeholder="13px"/><p>Font Size</p></label>';
				echo '<label><input class="color-picker" name="amna_fields[single][a][color]" type="text" value="'.$options['single']['a']['color'].'"/><p>Font Color</p></label>';
				echo '<label><input name="amna_fields[single][a][font-weight]" type="text" value="'.$options['single']['a']['font-weight'].'" placeholder="300"/><p>Font Weight</p></label>';
				echo '<label><input name="amna_fields[single][a][line-height]" type="text" value="'.$options['single']['a']['line-height'].'" placeholder="1.5"/><p>Line Height</p>';
				?>
			</div>
		</div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Post Meta
                <span>Display single blog page meta author name, category and date time</span>
        </div>
        <div class="fields">
			<input type="checkbox" class="checkbox-ui" id="sma" name="amna_fields[single][meta][author]" value="1" <?php checked( '1', amna_get_option( $options, array( 'single', 'meta', 'author' ), '0' ) ); ?> /><label for="sma">Author</label>
			<input type="checkbox" class="checkbox-ui" id="smdt" name="amna_fields[single][meta][datetime]" value="1" <?php checked( '1', amna_get_option( $options, array( 'single', 'meta', 'datetime' ), '0' ) ); ?> /><label for="smdt">Date/Time</label>
			<input type="checkbox" class="checkbox-ui" id="smd" name="amna_fields[single][meta][category]" value="1" <?php checked( '1', amna_get_option( $options, array( 'single', 'meta', 'category' ), '0' ) ); ?> /><label for="smd">Category</label>
		</div>
	</div>
		
	<div class="psection-field">
	    <div class="label">Related post
                <span>Enable or disable related post on single blog post</span>
        </div>
        <div class="fields">
			<input type="checkbox" class="checkbox-ui" id="related-post" name="amna_fields[single][relatedpost]" value="1" <?php checked( '1', amna_get_option( $options, array( 'single', 'relatedpost' ), '0' ) ); ?> /><label for="related-post">Show</label>
		</div>
	</div>
		
</div>
	
<?php

