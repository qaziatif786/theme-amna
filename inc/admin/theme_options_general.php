<div class="psection">
	<div class="psection-field"> 
    	<div class="label">Site Width
                <span>Set website default width</span>
        </div>
        <div class="fields">
            <?php 
            echo '<span><input name="amna_fields[site-width]" type="text" value="'.$options['site-width'].'" placeholder="1170px"/>Site Width</span>';
            ?>
        </div>
    </div>
    <div class="psection-field">
        <div class="label">Activate Testimonials
                <span>Activate testimonial post type</span>
        </div>
        <div class="fields">
            <span><input type="checkbox" class="checkbox-ui" name="amna_fields[testimonial]" id="activete-testimonial" value="1" <?php checked( '1', $options['testimonial'] ); ?> /><label for="activete-testimonial">Activate</label></span>
        </div>
    </div>
</div>