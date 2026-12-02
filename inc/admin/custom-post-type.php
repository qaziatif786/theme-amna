<?php
/*
@package amnatheme
	=============================================
			Custom Posts for theme support
	=============================================
*/
$options = get_option( 'amna_fields');
$testimonial_activation = $options['testimonial'];
if ( @$testimonial_activation == 1) {
	add_action('init','amna_testimonial_custom_post');
	add_theme_support( 'post-thumbnails', array( 'testimonial' ));
}

function amna_testimonial_custom_post() {
    $labels = array(
        'name' => 'Testimonials',
        'singular_name' => 'Testimonial',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Testimonial',
        'edit_item' => 'Edit Testimonial',
        'new_item' => 'New Testimonial',
        'view_item' => 'View Testimonial',
        'search_items' => 'Search Testimonials',
        'not_found' =>  'No Testimonials found',
        'not_found_in_trash' => 'No Testimonials in the trash',
        'parent_item_colon' => '',
    );
 
    register_post_type( 'testimonial', array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'exclude_from_search' => true,
        'query_var' => true,
        'rewrite' => true,
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 10,
        'supports' => array( 'title', 'editor', 'thumbnail' ),
        'register_meta_box_cb' => 'testimonial_meta_boxes', // Callback function for custom metaboxes
    ) );
	// Registring the category taxonomy
	register_taxonomy( 'categories', array('testimonial'), array(
        'hierarchical' => true, 
        'label' => 'Categories', 
        'singular_label' => 'Category', 
        'rewrite' => array( 'slug' => 'categories', 'with_front'=> false )
        )
    );

    register_taxonomy_for_object_type( 'categories', 'testimonial' );
}
// Adding meta boxex on testimonial 

function testimonial_meta_boxes() {
    add_meta_box( 'testimonial_form', 'Testimonial Details', 'testimonial_form', 'testimonial', 'normal', 'high' );
}
 
function testimonial_form($post){
    // Add a nonce field so we can check for it later when saving
    wp_nonce_field( 'save_testimonial_post_meta', 'testimonial_meta_box_nonce' );

    // Get Value of Fields From Database
    $locationT = get_post_meta( $post->ID, 'locationT', true);
	$designationT = get_post_meta( $post->ID, 'designationT', true);
	$companyT = get_post_meta( $post->ID, 'companyT', true);
	$linkT = get_post_meta( $post->ID, 'linkT', true);
	$ratingT = get_post_meta( $post->ID, 'ratingT', true);
     
?>     
<div class="row">
	<div class="label"><b>Location</b></div>
    <div class="fields"><input style="width:50%" type="text" name="locationT" value="<?php echo esc_attr($locationT); ?>"></div>
</div><br>
<div class="row">
	<div class="label"><b>Designation</b></div>
    <div class="fields"><input style="width:50%" type="text" name="designationT" value="<?php echo esc_attr($designationT); ?>"></div>
</div><br>
<div class="row">
	<div class="label"><b>Company</b></div>
    <div class="fields"><input style="width:50%" type="text" name="companyT" value="<?php echo esc_attr($companyT); ?>"></div>
</div><br>
<div class="row">
	<div class="label"><b>Website Link</b></div>
    <div class="fields"><input style="width:50%" type="text" name="linkT" value="<?php echo esc_url($linkT); ?>"></div>
</div><br>
<div class="row">
	<div class="label"><b>Rating</b></div>
    <select id="ratingT" name="ratingT" style="width:50%">
    <option value="">Select Rating</option>
    <option value="1" <?php selected($ratingT, '1') ?>>1</option>
    <option value="2" <?php selected($ratingT, '2') ?>>2</option>
    <option value="3" <?php selected($ratingT, '3') ?>>3</option>
    <option value="4" <?php selected($ratingT, '4') ?>>4</option>
	<option value="5" <?php selected($ratingT, '5') ?>>5</option>
    </select>
</div>

<?php  
    
}

// Saving Testimonial Meta boxes
function save_testimonial_post_meta($post_id){
    // Check if our nonce is set.
    if ( ! isset( $_POST['testimonial_meta_box_nonce'] ) ) {
        return;
    }

    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $_POST['testimonial_meta_box_nonce'], 'save_testimonial_post_meta' ) ) {
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check the user's permissions.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Check post type.
    if ( get_post_type( $post_id ) !== 'testimonial' ) {
        return;
    }

    if(isset($_POST["locationT"])) :
        update_post_meta($post_id, 'locationT', sanitize_text_field($_POST["locationT"]));
    endif;
	if(isset($_POST["designationT"])) :
        update_post_meta($post_id, 'designationT', sanitize_text_field($_POST["designationT"]));
    endif;
	if(isset($_POST["companyT"])) :
        update_post_meta($post_id, 'companyT', sanitize_text_field($_POST["companyT"]));
    endif;
	if(isset($_POST["linkT"])) :
        update_post_meta($post_id, 'linkT', esc_url_raw($_POST["linkT"]));
    endif;
	if(isset($_POST["ratingT"])) :
        update_post_meta($post_id, 'ratingT', sanitize_text_field($_POST["ratingT"]));
    endif;
}
add_action( 'save_post', 'save_testimonial_post_meta' );

// Manage Column for testimonial post
add_filter( 'manage_edit-testimonial_columns', 'amna_testimonial_edit_columns' );
function amna_testimonial_edit_columns( $columns ) {
    $columns = array(
        'cb' => '<input type="checkbox" />',
        'title' => 'Title',
        'testimonial' => 'Testimonial',
        'testimonial-designation' => 'Designation',
        'testimonial-company' => 'Business/Site',
        'testimonial-link' => 'Link',
		'testimonial-tes_rating' => 'Rating',
        'author' => 'Posted by',
        'date' => 'Date'
    );
 
    return $columns;
}
 
add_action( 'manage_posts_custom_column', 'amna_testimonial_columns', 10, 2 );
function amna_testimonial_columns( $column, $post_id ) {
    $values = get_post_custom( $post_id );
    $designation = isset( $values['designationT'] ) ? esc_attr( $values['designationT'][0] ) : "";
    $company = isset( $values['companyT'] ) ? esc_attr( $values['companyT'][0] ) : "";
	$link = isset( $values['linkT'] ) ? esc_attr( $values['linkT'][0] ) : "";
	$tes_rating = isset( $values['ratingT'] ) ? esc_attr( $values['ratingT'][0] ) : "";
	
    switch ( $column ) {
        case 'testimonial':
            the_excerpt();
            break;
        case 'testimonial-designation':
            if ( ! empty( $designation ) )
                echo $designation;
            break;
        case 'testimonial-company':
            if ( ! empty( $company ) )
                echo $company;
            break;
        case 'testimonial-link':
            if ( ! empty( $link ) )
                echo $link;
            break;
		case 'testimonial-tes_rating':
            if ( ! empty( $tes_rating ) )
                echo $tes_rating;
            break;
    }
}

function get_testimonial( $posts_per_page = null , $orderby = 'none', $testimonial_cat = null ) {
	global $post;
	ob_start();
	
    $args = array(
        'posts_per_page' => (int) $posts_per_page,
        'post_type' => 'testimonial',
        //'orderby' => $orderby,
        'no_found_rows' => true,
    );
	if ($testimonial_cat) {
        $args['tax_query'] = array(
			array(
				'taxonomy' => 'categories',
				'field' => 'name',
				'terms' => $testimonial_cat,
			)
		);
	}
	
    $query = new WP_Query( $args  );
	//echo '<pre>';print_r($query);echo '</pre>';
 
    $output = ''; 
	
	$output .= '<div id="testim" class="testim">';
	$output .= '<div class="wrap">';
	$output .= '<span id="right-arrow" class="arrow right fa fa-chevron-right"></span>';
	$output .= '<span id="left-arrow" class="arrow left fa fa-chevron-left "></span>';
	$output .= '<div id="testim-content" class="cont">';
					if ( $query->have_posts() ) {
						while ( $query->have_posts() ) : $query->the_post();
							$values = get_post_custom( $post->ID );
							$locationT = get_post_meta( $post->ID, 'locationT', true);
							$designationT = isset( $values['designationT'] ) ? esc_attr( $values['designationT'][0] ) : "";
							$companyT = isset( $values['companyT'] ) ? esc_attr( $values['companyT'][0] ) : "";
							$link = isset( $values['linkT'] ) ? esc_attr( $values['linkT'][0] ) : "";
							$title = (isset($atts['title']) ? $atts['title'] : false);
							$tes_rating = isset( $values['ratingT'] ) ? esc_attr( $values['ratingT'][0] ) : "";
							 
							$output .= '<div id="testimo-detail" class="">';
								if ( has_post_thumbnail() ) {
									$output .= '<div class="img">'.  get_the_post_thumbnail($post->ID)  . '</div>';
								}
								$output .= '<div class="t-name">'. get_the_title() . '</div>';
								if ($locationT) {
									$output .= '<div class="color-default">'. $locationT .'</div>';
								}
								$output .= '<p class="tes-content">'. get_the_content() .'</p>';
								if ($designationT) {
									$output .= '<p class="color-default">'. $designationT .'</p>';
								}
								
								
								if ($tes_rating) {
									$output .= '<div class="tes-rating color-default">';
										for($i = 1; $i <= $tes_rating; $i++) {
											$output .= '<i class="fa fa-star" aria-hidden="true"></i>';
										}
									$output .= '</div>';
								}
							$output .= '</div>';
						endwhile;
						wp_reset_postdata();
					} 
			$output .= '</div>';
			
			$output .= '<ul id="testim-dots" class="dots">';
					if ( $query->have_posts() ) {
					while ( $query->have_posts() ) : $query->the_post(); 
						$output .= '<li class="dot active"></li>';
						 endwhile;
							wp_reset_postdata();
						} 
			$output .= '</ul>';
			

		$output .= '</div>';
	$output .= '</div>';
	return $output;
}
add_shortcode( 'testimonial', 'testimonial_shortcode' );
/**
 * Shortcode to display testimonials
 *
 * [testimonial posts_per_page="1" orderby="none" testimonial_cat=""] 
*/
function testimonial_shortcode( $atts ) {
    extract( shortcode_atts( array(
        'posts_per_page' => '-1',
        'orderby' => 'none',
        'testimonial_cat' => '',
    ), $atts ) );
 
    return get_testimonial( $posts_per_page, $orderby, $testimonial_cat );
} 