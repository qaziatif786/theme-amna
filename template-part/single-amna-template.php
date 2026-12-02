<?php
/**
 * Preview & Elementor Editor Wrapper for amna_template CPT.
 *
 * @package Amna
 */

get_header();
?>

<main id="amna-builder-preview" class="amna-builder-preview" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main><!-- #amna-builder-preview -->

<?php
get_footer();
