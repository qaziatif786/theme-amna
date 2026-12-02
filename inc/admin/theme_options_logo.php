<div class="psection">
	<div class="psection-field">
        <div class="label">Logo
            <span>Upload Logo</span>
        </div>
        <div class="fields">
            <?php 
            $logo = $options['logo']['upload_logo'];
                if ($logo){
                    echo '<img src="'.$logo.'" id="logo-admin" height="30"> <input type="hidden" id="upload-logo" name="amna_fields[logo][upload_logo]" value="'.$logo.'">';
                    echo '<input type="button" class="button button-s" id="upload-logo-admin" value="Upload Logo">';
                    echo '<input type="button" class="button button-s" id="remove-logo-admin" value="Remove Logo">';
                }
                else {
                    echo '<img src="'.$logo.'" id="logo-admin" height="30">';
                    echo '<input type="hidden" id="upload-logo" name="amna_fields[logo][upload_logo]" value="'.$logo.'"> <input type="button" class="button button-s" id="upload-logo-admin" value="Upload Logo">';
            }
            ?>
       </div>
    </div>

    <div class="psection-field">
        <div class="label">Heigh/Width
            <span>Change logo height and width</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input type="text" name="amna_fields[logo][width]" value="'.$options['logo']['width'].'" placeholder="200px">Width</span>';
            echo '<span><input type="text" name="amna_fields[logo][height]" value="'.$options['logo']['height'] .'" placeholder="100px">Height</span>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Padding
            <span>Change Logo padding</span>
        </div>
        <div class="fields">
            <?php
            echo '<span><input type="text" name="amna_fields[logo][padding-top]" value="'.$options['logo']['padding-top'].'" placeholder="0px">Padding Top</span>';
            echo '<span><input type="text" name="amna_fields[logo][padding-right]" value="'.$options['logo']['padding-right'].'" placeholder="0px">Padding Right</span>';
            echo '<span><input type="text" name="amna_fields[logo][padding-bottom]" value="'.$options['logo']['padding-bottom'].'" placeholder="0px">Padding Bottom</span>';
            echo '<span><input type="text" name="amna_fields[logo][padding-left]" value="'.$options['logo']['padding-left'].'" placeholder="0px">Padding Left</span>';
            ?>
        </div>
    </div>

</div>
        
    
    


    

    