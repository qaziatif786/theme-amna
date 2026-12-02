<?php 

/**
 * Extend Recent Posts Widget 
 *
 * Adds different formatting to the default WordPress Recent Posts Widget
 */

class Amna_Model_Popup extends WP_Widget { 
	public function __construct() { 
		$widget_ops = array('classname' => 'widget_model_popup', 'description' => __( "Model Popup Widget") );
		parent::__construct('model-popup-widget', __('Amna Model Popup Widget'), $widget_ops);
		$this->alt_option_name = 'widget_model_popup_widget';

		add_action( 'save_post', array($this, 'flush_widget_cache') );
		add_action( 'deleted_post', array($this, 'flush_widget_cache') );
		add_action( 'switch_theme', array($this, 'flush_widget_cache') );
	}

	public function widget( $args, $instance ){
		$cache = array();
		if ( ! $this->is_preview() ) {
			$cache = wp_cache_get( 'widget_model_popup_widget_cache', 'widget' );
		}

		if ( ! is_array( $cache ) ) {
			$cache = array();
		}

		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		if ( isset( $cache[ $args['widget_id'] ] ) ) {
			echo $cache[ $args['widget_id'] ];
			return;
		}
		ob_start();
		$popup_id = isset( $instance['popup_id'] ) ? esc_attr( $instance['popup_id'] ) : '';
		$video_type	= isset( $instance['video_type'] ) ? $instance['video_type'] : '';
		$video_link = isset( $instance['video_link'] ) ? esc_url( $instance['video_link'] ) : '';
		
		echo '<div id="" class="amna_popup '.$popup_id.'">';
		echo		'<a href="#" class="close-btn">×</a>';
		echo	'<div class="popup-box">';
		echo		'<div class="popup-container">';
		if ($video_type === 'youtube') {
			echo '<iframe data-src="'.$video_link.'" width="100%" height="100%" frameborder="0" hspace="0" vspace="0" scrolling="scroll" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" allow=""></iframe>';
		}
		if ($video_type === 'vimeo') {
			echo '<iframe data-src="'.$video_link.'" width="100%" height="100%" frameborder="0" hspace="0" vspace="0" scrolling="scroll" webkitallowfullscreen="" mozallowfullscreen="" allowfullscreen="" allow=""></iframe>';
		}
		echo		'</div>';
		echo	'</div>';
		echo	'</div>';
		echo ' <script>
			jQuery( document ).ready(function() {
				jQuery("#'. $popup_id .'").on("click",function(e) {
					e.preventDefault();
					jQuery(".'.$popup_id.'").fadeIn("slow");
					jQuery(".'.$popup_id.' iframe").attr("src","'.$video_link.'");
				});
				jQuery(".amna_popup .close-btn").click(function(e){
					e.preventDefault();
					jQuery(".amna_popup").fadeOut("slow");
					jQuery(".'.$popup_id.' iframe").removeAttr("src");
				});
			});
		</script>';
		
		if ( ! $this->is_preview() ) {
			$cache[ $args['widget_id'] ] = ob_get_flush();
			wp_cache_set( 'widget_model_popup_widget_cache', $cache, 'widget' );
		} else {
			ob_end_flush();
		}
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['popup_id'] = isset( $new_instance['popup_id'] ) ? esc_attr( $new_instance['popup_id'] ) : '';
		$instance['video_type']   = isset( $new_instance['video_type'] ) ? wp_strip_all_tags( $new_instance['video_type'] ) : '';
		$instance['video_link'] = isset( $new_instance['video_link'] ) ? esc_url( $new_instance['video_link'] ) : '';
		$this->flush_widget_cache();

		$alloptions = wp_cache_get( 'alloptions', 'options' );
		if ( isset($alloptions['widget_model_popup_widget']) )
			delete_option('widget_model_popup_widget');
		return $instance;
	}

	public function flush_widget_cache() {
		wp_cache_delete('widget_model_popup_widget_cache', 'widget');
	}

	public function form( $instance ) {
		$popup_id   = isset( $instance['popup_id'] ) ? esc_attr( $instance['popup_id'] ) : '';
		$video_type   = isset($instance['video_type']) ? $instance['video_type'] : '';
		$video_link	= isset( $instance['video_link'] ) ? esc_url( $instance['video_link'] ) : '';

		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'popup_id' ); ?>"><?php _e( 'Popup ID:' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'popup_id' ); ?>" type="text" value="<?php echo $popup_id; ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'video_type' ); ?>"><?php _e( 'Video Type' ); ?></label>
			<select id="<?php echo $this->get_field_id( 'video_type' ); ?>" name="<?php echo $this->get_field_name( 'video_type' ); ?>">
				<option>Select Video Type</option>
				<option <?php selected( $instance['video_type'], 'youtube'); ?> value="youtube">Youtube</option>
				<option <?php selected( $instance['video_type'], 'vimeo'); ?> value="vimeo">Vimeo</option>
			</select>
			<?php echo $video_type ?>
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'video_link' ); ?>"><?php _e( 'Video link' ); ?></label>
		<input id="<?php echo $this->get_field_id( 'video_link' ); ?>" name="<?php echo $this->get_field_name( 'video_link' ); ?>" type="text" class="widefat link" value="<?php echo $video_link ?>" placeholder="https://" pattern="((\w+:)?\/\/\w.*|\w+:(?!\/\/$)|\/|\?|#).*">
		</p>
		
		<?php
	}
}

function Amna_Model_Popup_widget() {
	register_widget( 'Amna_Model_Popup' );
}
add_action( 'widgets_init', 'Amna_Model_Popup_widget' );