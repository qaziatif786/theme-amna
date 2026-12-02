<?php
/**
 * @package amna
 * @since amna 1.0
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>    <header class="entry-header">        <?php if ( !is_page() ) { ?>            <h1 class="entry-title">                <a href="<?php the_permalink(); ?>">                    <?php the_title(); ?>                </a>            </h1>        <?php } ?>    </header><!-- .entry-header -->   	<div class="post-content">
        <?php if ( is_page() || is_single() ) {             the_content();
        }         else {            the_excerpt();        }        ?>    </div></article><!-- #post-<?php the_ID(); ?> -->