<?php
/**
 * @package amna
 * @since amna 1.0
 */
$options   = get_option( 'amna_fields', array() );
$thumbnail = amna_get_option( $options, array( 'blog', 'featured_img' ), '2' ); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>	
    <div class="card-view">		
        <header>			
            <?php if ( '1' === (string) $thumbnail && has_post_thumbnail() ) : ?>
                <?php if ( ! is_single() ) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
                <?php else : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php endif; ?>
            <?php endif; ?>			
            <?php if (!is_single()) { ?>
                <h1 class="heading">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>				
                </h1>
                <?php } ?>
            <?php if (is_single()) { ?>
                <h1 class="heading">
                    <?php the_title(); ?>
                </h1>
			<?php } ?>			
			<?php if ( '2' === (string) $thumbnail && has_post_thumbnail() ) : ?>
                <?php if ( ! is_single() ) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
                <?php else : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php endif; ?>
            <?php endif; ?>
		</header><!-- .entry-header -->
		
		<?php amna_post_meta() ?>
		
		<div class="post-content">
			<?php if (is_page() || is_single()) {
                the_content();
            } else {
                the_excerpt();
            }
            ?>
		</div>
	</div>
</article><!-- #post-<?php the_ID(); ?> -->

<?php amna_social_buttons(); ?>
<?php amna_related_post(); ?>