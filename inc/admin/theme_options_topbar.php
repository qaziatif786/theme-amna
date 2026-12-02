<div class="psection">
    <div class="psection-field">
        <div class="label">Activate topbar
            <span>Click active to activate topbar</span>
        </div>
        <div class="fields">
            <?php //$enable_topbar = get_option('amna_topbar_enable_checkbox');  ?>
            <input type="checkbox" class="checkbox-ui" id="activate-topbar" name="amna_fields[topbar][activate]" value="1" <?php checked( '1', $options['topbar']['activate'] ); ?> />
            <label for="activate-topbar">Activate</label>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Topbar Background
            <span>Change Topbar background color</span>
        </div>
        <div class="fields">
            <?php 
            echo '<span><input class="color-picker" name="amna_fields[topbar][background-color]" type="text" value="'.$options['topbar']['background-color'].'"/>Backgorund Color</<span>'; 
            ?>
        </div>
    </div>

    <div class="psection-field">
        <div class="label">Topbar width
            <span>Change Topbar width</span>
        </div>
        <div class="fields">
            <?php $topbar_width = get_option('amna_topbar_width_group');
    	    echo '<span><input name="amna_fields[topbar][max-width]" type="text" value="'.$options['topbar']['max-width'].'" placeholder="1170px"/>Topbar Width</span>'; ?>
    	</div>
    </div>

    <div class="psection-field">
        <div class="label">Font color 
            <span>Change Topbar font color</span>
        </div>
        <div class="fields">   
            <?php $topbar_textcolor = get_option('amna_topbar_text_color_group');
    	    echo '<span><input class="color-picker" name="amna_fields[topbar][color]" type="text" value="'.$options['topbar']['color'].'" />Topbar Text Color</span>'; ?>
    	</div>
    </div>
</div>
<?php 

