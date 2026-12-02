<div class="psection">
	<div class="psection-field"> 
	    <div class="label">Footer background
                <span>Change footer background color</span>
        </div>
        <div class="fields">
            <?php 
            echo '<span><input id="footer-bg" class="color-picker" name="amna_fields[footer][background-color]" type="text" value="'.$options['footer']['background-color'].'" />Background Color</span>';
            
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Footer width
                <span>Change footer width</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input name="amna_fields[footer][max-width]" type="text" value="'.$options['footer']['max-width'].'" placeholder="1170px"/>Width</span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Padding
                <span>Change footer padding</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input type="text" name="amna_fields[footer][padding-top]" value="'.$options['footer']['padding-top'].'" placeholder="0px">Padding Top</span>';
            echo '<span><input type="text" name="amna_fields[footer][padding-right]" value="'.$options['footer']['padding-right'].'" placeholder="0px">Padding Right</span>';
            echo '<span><input type="text" name="amna_fields[footer][padding-bottom]" value="'.$options['footer']['padding-bottom'].'" placeholder="0px">Padding Bottom</span>';
            echo '<span><input type="text" name="amna_fields[footer][padding-left]" value="'.$options['footer']['padding-left'].'" placeholder="0px">Padding Left</span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Footer heading
                <span>Change footer heading font-size and color</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input class="" name="amna_fields[footer][heading][font-size]" type="text" value="'.$options['footer']['heading']['font-size'].'" placeholder="13px"/>Font Size</span>';
            echo '<span><input class="color-picker" name="amna_fields[footer][heading][color]" type="text" value="'.$options['footer']['heading']['color'].'"/>Heading Color</span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Footer text 
                <span>Change footer text font-size and color</span>
        </div>
        <div class="fields">
            <?php
                echo '<span><input class="" name="amna_fields[footer][p][font-size]" type="text" value="'.$options['footer']['p']['font-size'].'" placeholder="13px"/>Font Size</span>';
                echo '<span><input class="color-picker" name="amna_fields[footer][p][color]" type="text" value="'.$options['footer']['p']['color'].'"/>Text Color</span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Footer link
                <span>Change footer link font-size and color</span>
        </div>
        <div class="fields">
            <?php
                echo '<span><input class="" name="amna_fields[footer][a][font-size]" type="text" value="'.$options['footer']['a']['font-size'].'" placeholder="13px"/>Font Size</span>';
                echo '<span><input class="color-picker" name="amna_fields[footer][a][color]" type="text" value="'.$options['footer']['a']['color'].'"/>Link Color</span>';
            ?>
        </div>
    </div>
</div>
