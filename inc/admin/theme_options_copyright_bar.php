<div class="psection">
	<div class="psection-field">
        <div class="label">Copyright bar
                <span>Enable/Disable copyright bar</span>
        </div> 
        <div class="fields">
            <input type="checkbox" class="checkbox-ui" id="activate-copyrightbar" name="amna_fields[cpright][active]" value="1" <?php checked( '1', $options['cpright']['active'] ); ?> />
            <label for="activate-copyrightbar">Activate</label>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Copyright background
                <span>Change copyright bar background color</span>
        </div>
        <div class="fields">
                <?php
                echo '<span><input class="color-picker" name="amna_fields[cpright][background-color]" type="text" value="'. $options['cpright']['background-color'].'"/>Backgorund Color</span>';
                ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Width
                <span>Change default copyright bar width</span>
        </div>
        <div class="fields">
                <?php
                echo '<span><input name="amna_fields[cpright][max-width]" type="text" value="'. esc_attr( amna_get_option( $options, array( 'cpright', 'max-width' ) ) ) .'" placeholder="1170px"/>Width</span>';
                ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Padding
                <span>Set copyright bar padding (Top, Right, Bottom, Left)</span>
        </div>
        <div class="fields">
            <span><input type="text" name="amna_fields[cpright][padding-top]" value="<?php echo esc_attr( amna_get_option( $options, array( 'cpright', 'padding-top' ) ) ); ?>" placeholder="10px">Top</span>
            <span><input type="text" name="amna_fields[cpright][padding-right]" value="<?php echo esc_attr( amna_get_option( $options, array( 'cpright', 'padding-right' ) ) ); ?>" placeholder="0px">Right</span>
            <span><input type="text" name="amna_fields[cpright][padding-bottom]" value="<?php echo esc_attr( amna_get_option( $options, array( 'cpright', 'padding-bottom' ) ) ); ?>" placeholder="10px">Bottom</span>
            <span><input type="text" name="amna_fields[cpright][padding-left]" value="<?php echo esc_attr( amna_get_option( $options, array( 'cpright', 'padding-left' ) ) ); ?>" placeholder="0px">Left</span>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Text styling
                <span>Change copyright text styling</span>
        </div>
        <div class="fields">
        <?php 
            echo '<span><input name="amna_fields[cpright][p][font-size]" type="text" value="'.$options['cpright']['p']['font-size'].'" />Font Size</span>';
            echo '<span><input class="color-picker" name="amna_fields[cpright][p][color]" type="text" value="'.$options['cpright']['p']['color'].'" />Color</span>';
            echo '<span><input name="amna_fields[cpright][p][font-weight]" type="text" value="'.$options['cpright']['p']['font-weight'].'" />Font Weight</span>';
            
        ?>
        </div>
    </div>
    
    <div class="psection-field">
        <div class="label">Copyright Text
                <span>Change footer copyright information </span>
        </div> 
        <div class="fields">
                <?php
                echo '<input name="amna_fields[cpright][text]" type="text" value="'. $options['cpright']['text'].'" placeholder="&copy; 2020 Amna Themes " style="width:200px" />';
                ?>
        </div>
    </div>
</div>
