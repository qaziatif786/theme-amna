<div class="psection">
	<div class="psection-field">
        <div class="label">Head code
                <span>Add your code here. This will display in head</span>
        </div>
        <div class="fields">
            <?php
            echo '<textarea  class="" name="amna_fields[custom][head_code]" rows="10" cols="80"/>'.$options['custom']['head_code'].'</textarea>';
            ?>
        </div>
    </div>
    <div class="psection-field">
        <div class="label">Footer
                <span>Add your footer code here. This section will display code in footer</span>
        </div>
        <div class="fields">
            <?php 
            echo '<textarea  class="" name="amna_fields[custom][footer_code]" rows="10" cols="80"/>'.$options['custom']['footer_code'].'</textarea>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Custom Css
                <span>Add your custom css here with including style tag</span>
        </div>
        <div class="fields">
            <?php 
            echo '<textarea  class="" name="amna_fields[custom][css]" rows="10" cols="80"/>'.$options['custom']['css'].'</textarea>';
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Custom 
                <span>Add your custom js here include script tags </span>
        </div>
        <div class="fields">
            <?php
            echo '<textarea  class="" name="amna_fields[custom][js]" rows="10" cols="80"/>'.$options['custom']['js'].'</textarea>';
            ?>
        </div>
    </div>
</div>