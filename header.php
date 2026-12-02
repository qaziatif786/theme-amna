<?php
/**
 * Header file for the Amna default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Anma
 * @since Amna 1.0
 */

?><!DOCTYPE html>
<?php
$options       = get_option( 'amna_fields', array() );
$header_layout = amna_get_option( $options, array( 'header', 'type' ), '1' );
?>


<html class="no-js" <?php language_attributes(); ?>>

	<head>

		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1.0" >

		<link rel="profile" href="https://gmpg.org/xfn/11">

		<?php wp_head(); ?>

	</head>

	<body <?php body_class(); ?>>

		<?php
		wp_body_open();
		do_action( 'amna_header' );
		?>