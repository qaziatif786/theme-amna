<div class="psection">
	<div class="psection-field">
	    <div class="label">Stick Header
                <span>Enable sticky header</span>
        </div>
        <div class="fields">
            <span><input type="checkbox" class="checkbox-ui" id="sticky-header" name="amna_fields[header][sticky-header]" value="1" <?php checked( '1', $options['header']['sticky-header'] ); ?> />
            <label for="sticky-header"> Activate </label></span>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Header background
                <span>Change header background color</span>
        </div>
        <div class="fields">
            <?php 
            echo '<span><input id="header-bg" class="color-picker" name="amna_fields[header][background-color]" type="text" value="'.$options['header']['background-color'].'"/>Background color<span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Header Width
                <span>Set header default width</span>
        </div>
        <div class="fields">
            <?php 
            echo '<span><input name="amna_fields[header][max-width]" type="text" value="'.$options['header']['max-width'].'" placeholder="1170px"/>Header Width<span>'; 
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Padding
                <span>Change header padding</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input type="text" name="amna_fields[header][padding-top]" value="'.$options['header']['padding-top'].'" placeholder="0px">Padding Top</span>';
            echo '<span><input type="text" name="amna_fields[header][padding-right]" value="'.$options['header']['padding-right'].'" placeholder="0px">Padding Right </span>';
            echo '<span><input type="text" name="amna_fields[header][padding-bottom]" value="'.$options['header']['padding-bottom'].'" placeholder="0px">Padding Bottom </span>';
            echo '<span><input type="text" name="amna_fields[header][padding-left]" value="'.$options['header']['padding-left'].'" placeholder="0px">Padding Left</span>';
            ?>
        </div>
    </div>
	
	<div class="psection-field header-type">
	    <div class="label">Header Type
                <span>Select header layout</span>
        </div>
        <div class="fields">
    		<input class="check-img" id="ht1" type="radio" name="amna_fields[header][type]" value="1" <?php checked( '1', $options['header']['type'] ); ?> /> <label for="ht1"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/header-v1.png' ?>" /></label>
    		<input class="check-img" id="ht2" type="radio" name="amna_fields[header][type]" value="2" <?php checked( '2', $options['header']['type'] ); ?> /> <label for="ht2"><img src="<?php echo get_template_directory_uri()  . '/inc/admin/assets/images/header-v2.png' ?>" /></label>
    	</div>
	</div>
</div>
