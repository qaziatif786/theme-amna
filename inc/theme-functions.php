<?php
// Logo Function.
function amana_header_logo() {
	$options     = get_option( 'amna_fields', array() );
	$logo        = amna_get_option( $options, array( 'logo', 'upload_logo' ), '' );
	$logo_width  = amna_get_option( $options, array( 'logo', 'width' ), '' );
	$logo_height = amna_get_option( $options, array( 'logo', 'height' ), '' );
	$home_url    = esc_url( home_url( '/' ) );
	$site_name   = get_bloginfo( 'name' );

	if ( ! empty( $logo ) ) {
		?>
		<a href="<?php echo $home_url; ?>"><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $site_name . ' Logo' ); ?>"<?php echo '' !== $logo_width ? ' width="' . esc_attr( $logo_width ) . '"' : ''; ?><?php echo '' !== $logo_height ? ' height="' . esc_attr( $logo_height ) . '"' : ''; ?>/></a>
		<?php
	} else {
		?>
		<a href="<?php echo $home_url; ?>"><?php echo esc_html( $site_name ); ?></a>
		<?php
	}
}

// Copyright Bar Footer.
function amna_footer_copyright_bar() {
	$options          = get_option( 'amna_fields', array() );
	$enable_copyright = amna_get_option( $options, array( 'cpright', 'active' ), '0' );
	$copyright_text   = amna_get_option( $options, array( 'cpright', 'text' ), '' );
	if ( '1' === (string) $enable_copyright ) {
		?>
		<div id="footer-credit">
			<div class="site-width">
				<p class="footer-copyright"><?php echo wp_kses_post( $copyright_text ); ?></p>
			</div>
		</div>
		<?php
	}
}

add_action( 'beforeheader', 'amna_blog_post_headers' );

function amna_blog_post_headers() {
	$options       = get_option( 'amna_fields', array() );
	$single_header = amna_get_option( $options, array( 'single', 'header', 'active' ), '0' );
	if ( is_single() ) {
		if ( '1' === (string) $single_header ) {
			echo '<div class="title-header"><h1>' . esc_html( get_the_title() ) . '</h1></div>';
		}
	} else {
		echo '<div class="title-header"><h1>' . esc_html__( 'Blog', 'amna' ) . '</h1></div>';
	}
}

function amna_blog_excerpt_length( $length ) {
	$options        = get_option( 'amna_fields', array() );
	$custom_length  = amna_get_option( $options, array( 'blog', 'excerpt', 'lenght' ), '' );
	return ( is_numeric( $custom_length ) && (int) $custom_length > 0 ) ? (int) $custom_length : $length;
}
add_filter( 'excerpt_length', 'amna_blog_excerpt_length', 999 );

function amna_excerpt_more( $more ) {
	$options   = get_option( 'amna_fields', array() );
	$read_more = amna_get_option( $options, array( 'blog', 'excerpt', 'read_more' ), '' );
	$label     = ! empty( $read_more ) ? $read_more : __( 'Read more', 'amna' );
	return ' <br /><a href="' . esc_url( get_the_permalink() ) . '" rel="nofollow" class="blog-readmore">' . esc_html( $label ) . '</a>';
}
add_filter( 'excerpt_more', 'amna_excerpt_more' );

function amna_social_buttons() {
	global $post;
	if ( ! $post ) {
		return;
	}
	$permalink = rawurlencode( get_permalink( $post->ID ) );
	$title     = rawurlencode( get_the_title() );
	$thumbnail = rawurlencode( (string) get_the_post_thumbnail_url() );
	$content   = '';
	if ( ! is_feed() && ! is_home() && ! is_page() ) {
		$content .= '<div class="amna-social-buttons">
		<h2>' . esc_html__( 'Share us', 'amna' ) . '</h2>
		<div class="share-now">
			<a class="icon-fb" href="' . esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $permalink ) . '"
				 onclick="window.open(this.href, \'facebook-share\',\'width=580,height=296\');return false;">
				<i class="fa fa-facebook-square" aria-hidden="true"></i>
			</a>

			<a class="icon-twitter" href="' . esc_url( 'https://twitter.com/share?text=' . $title . '&url=' . $permalink ) . '"
				onclick="window.open(this.href, \'twitter-share\', \'width=550,height=235\');return false;">
				<i class="fa fa-twitter" aria-hidden="true"></i>
			</a>

			<a class="icon-linkedin" href="' . esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $permalink ) . '"
				onclick="window.open(this.href, \'linkedin-share\', \'width=550,height=235\');return false;">
				<i class="fa fa-linkedin" aria-hidden="true"></i>
			</a>

			<a class="icon-pint" href="' . esc_url( 'https://pinterest.com/pin/create/button/?url=' . $permalink . '&media=' . $thumbnail . '&description=' ) . '"
				 onclick="window.open(this.href, \'pinterest-share\',\'width=580,height=296\');return false;">
				<i class="fa fa-pinterest" aria-hidden="true"></i>
			</a>

			<a class="icon-whatsapp" href="' . esc_url( 'https://api.whatsapp.com/send?text=' . $permalink ) . '"
				 onclick="window.open(this.href, \'whatsapp-share\',\'width=580,height=296\');return false;">
				<i class="fa fa-whatsapp" aria-hidden="true"></i>
			</a>
		</div>
		</div>';
	}
	echo $content;
}

function amna_related_post() {
	if ( ! is_single() ) {
		return;
	}
	$options      = get_option( 'amna_fields', array() );
	$show_related = amna_get_option( $options, array( 'single', 'relatedpost' ), '0' );
	if ( '1' !== (string) $show_related ) {
		return;
	}

	$post_id    = get_the_ID();
	$cat_ids    = array();
	$categories = get_the_category( $post_id );

	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		foreach ( $categories as $category ) {
			$cat_ids[] = $category->term_id;
		}
	}

	$current_post_type = get_post_type( $post_id );
	$related_posts     = array();

	if ( ! empty( $cat_ids ) ) {
		$same_cat_query = new WP_Query(
			array(
				'category__in'        => $cat_ids,
				'post_type'           => $current_post_type,
				'post__not_in'        => array( $post_id ),
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
			)
		);
		$related_posts = $same_cat_query->posts;
	}

	if ( count( $related_posts ) < 3 ) {
		$exclude_ids = array_merge( array( $post_id ), wp_list_pluck( $related_posts, 'ID' ) );
		$fill_query  = new WP_Query(
			array(
				'post_type'           => $current_post_type,
				'post__not_in'        => $exclude_ids,
				'posts_per_page'      => 3 - count( $related_posts ),
				'ignore_sticky_posts' => true,
			)
		);
		$related_posts = array_merge( $related_posts, $fill_query->posts );
	}

	if ( ! empty( $related_posts ) ) {
		global $post;
		$original_post = $post;
		echo '<div class="related-post">';
		foreach ( $related_posts as $post ) {
			setup_postdata( $post );
			?>
			<article class="post-grid">
				<a href="<?php the_permalink(); ?>">
					<div class="related-thumb"><?php the_post_thumbnail(); ?></div>
					<h2><?php the_title(); ?></h2>
				</a>
			</article>
			<?php
		}
		$post = $original_post;
		wp_reset_postdata();
		echo '</div>';
	}
}

/**
 * Post Meta
 *
 * Getting Post Meta to display post information on post pages
 */
function amna_post_meta() {
	if ( ! is_single() ) {
		return;
	}
	$options       = get_option( 'amna_fields', array() );
	$show_author   = ( '1' === (string) amna_get_option( $options, array( 'single', 'meta', 'author' ), '0' ) );
	$show_datetime = ( '1' === (string) amna_get_option( $options, array( 'single', 'meta', 'datetime' ), '0' ) );
	$show_category = ( '1' === (string) amna_get_option( $options, array( 'single', 'meta', 'category' ), '0' ) );

	if ( ! $show_author && ! $show_datetime && ! $show_category ) {
		return;
	}
	?>
	<div class="post-meta">
		<div class="meta-info">
			<?php if ( $show_author ) : ?>
				<div class="author-name">
					<i class="fa fa-user" aria-hidden="true"></i> <?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?>
				</div>
			<?php endif; ?>
			<?php if ( $show_datetime ) : ?>
				<div class="meta-date">
					<i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo esc_html( get_the_date( 'M Y' ) ); ?>
				</div>
			<?php endif; ?>
			<?php if ( $show_category ) : ?>
				<div class="meta-category">
					<i class="fa fa-link" aria-hidden="true"></i>
					<?php
					$categories = get_the_category();
					if ( ! empty( $categories ) ) {
						echo esc_html( $categories[0]->name );
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
 


/**
 * Extend Recent Posts Widget 
 *
 * Adds different formatting to the default WordPress Recent Posts Widget
 */

class Amna_Recent_Posts_Thumbnail extends WP_Widget { 
	public function __construct() { 
		$widget_ops = array('classname' => 'widget_recent_entries_thumbnail', 'description' => __( "Your site&#8217;s most recent Posts with thumbnail.") );
		parent::__construct('recent-posts-thumbnail', __('Amna Recent Post'), $widget_ops);
		$this->alt_option_name = 'widget_recent_entries_thumbnail';

		add_action( 'save_post', array($this, 'flush_widget_cache') );
		add_action( 'deleted_post', array($this, 'flush_widget_cache') );
		add_action( 'switch_theme', array($this, 'flush_widget_cache') );
	}

	public function widget( $args, $instance ){
		$cache = array();
		if ( ! $this->is_preview() ) {
			$cache = wp_cache_get( 'widget_recent_posts_thumbnail', 'widget' );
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
		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : '';
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
			$number = 5;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;

		$r = new WP_Query( apply_filters( 'widget_posts_args', array(
			'posts_per_page'      => $number,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true
		) ) );

		if ($r->have_posts()) :
			echo $args['before_widget'];
			if ( $title ){ 
				echo $args['before_title'] . $title . $args['after_title']; 
			} 

			echo '<div class="article-list">';
			while ( $r->have_posts() ) : 
				$r->the_post(); ?>
				<div class="article-main">
						<div class="article-tumb"><a href="<?php echo get_permalink(); ?>"><?php the_post_thumbnail( 'small' ); ?></a></div>
						<div class="article-detail">
							<div class="article-exc">
								<h2><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php $excerpt= get_the_excerpt();
										echo substr($excerpt, 0, 100); ?> <span class="read-more"><a href="<?php echo get_permalink(); ?>">Read More </span></a></p>
							</div>
						</div>
					</div>
			<?php endwhile; 
			echo '</div>';
			echo $args['after_widget'];
			wp_reset_postdata(); 
		endif; 
		if ( ! $this->is_preview() ) {
			$cache[ $args['widget_id'] ] = ob_get_flush();
			wp_cache_set( 'widget_recent_posts_thumbnail', $cache, 'widget' );
		} else {
			ob_end_flush();
		}
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$this->flush_widget_cache();

		$alloptions = wp_cache_get( 'alloptions', 'options' );
		if ( isset($alloptions['widget_recent_entries_thumbnail']) )
			delete_option('widget_recent_entries_thumbnail');
		return $instance;
	}

	public function flush_widget_cache() {
		wp_cache_delete('widget_recent_posts_thumbnail', 'widget');
	}

	public function form( $instance ) {
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
		?>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />

		<label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php _e( 'Number of posts to show:' ); ?></label>
		<input id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="text" value="<?php echo $number; ?>" size="3" />
		<br>
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>"><?php _e( 'Display post date?' ); ?></label>
		<input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<?php
	}
}
if ( function_exists( 'add_theme_support' ) ) {
	add_image_size( 'the-post-thumb', 60, 9999 ); 
}
function register_Amna_Recent_Posts_Thumbnail() {
	register_widget( 'Amna_Recent_Posts_Thumbnail' );
}
add_action( 'widgets_init', 'register_Amna_Recent_Posts_Thumbnail' );

/**
 * Use post ID query URL for amna_template permalinks instead of slug.
 *
 * @param string  $post_link Generated permalink.
 * @param WP_Post $post      Post object.
 * @return string
 */
function amna_template_id_permalink( $post_link, $post ) {
	if ( $post instanceof WP_Post && 'amna_template' === $post->post_type ) {
		return add_query_arg(
			array(
				'post_type' => 'amna_template',
				'p'         => $post->ID,
			),
			home_url( '/' )
		);
	}
	return $post_link;
}
add_filter( 'post_type_link', 'amna_template_id_permalink', 10, 2 );

/**
 * Block unauthenticated direct access to amna_template URLs and prevent indexing.
 */
function amna_template_protect_direct_access() {
	if ( ! is_singular( 'amna_template' ) ) {
		return;
	}

	if ( ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
	}

	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
		$template_404 = get_404_template();
		if ( $template_404 ) {
			include $template_404;
		}
		exit;
	}
}
add_action( 'template_redirect', 'amna_template_protect_direct_access' );

/**
 * Force noindex, nofollow, noarchive robots meta on amna_template previews.
 *
 * @param array<string, bool> $robots Robots directives.
 * @return array<string, bool>
 */
function amna_template_robots_noindex( $robots ) {
	if ( is_singular( 'amna_template' ) ) {
		$robots['noindex']   = true;
		$robots['nofollow']  = true;
		$robots['noarchive'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'amna_template_robots_noindex' );

/**
 * Exclude amna_template from WordPress XML sitemaps.
 *
 * @param array<string, WP_Post_Type> $post_types Sitemap post types.
 * @return array<string, WP_Post_Type>
 */
function amna_exclude_template_from_sitemaps( $post_types ) {
	unset( $post_types['amna_template'] );
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'amna_exclude_template_from_sitemaps' );

/**
 * Get the active template post ID for a given location.
 *
 * @param string $location Location key: header, footer, blog, single.
 * @return int Active template ID, or 0 if none.
 */
function amna_get_active_template_id( $location ) {
	$types = function_exists( 'amna_template_types' ) ? amna_template_types() : array();
	if ( ! array_key_exists( $location, $types ) ) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'amna_template',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => '_amna_template_type',
					'value' => $location,
				),
				array(
					'key'   => '_amna_template_active',
					'value' => '1',
				),
			),
		)
	);

	if ( empty( $posts ) ) {
		return 0;
	}

	$current_id          = (int) get_queried_object_id();
	$uses_display_rules  = in_array( $location, array( 'header', 'footer' ), true );
	$best_id             = 0;
	$best_priority       = 0;

	foreach ( $posts as $post_id ) {
		$template_id = (int) $post_id;

		if ( is_singular( 'amna_template' ) && $current_id === $template_id ) {
			continue;
		}
		if ( isset( $_GET['elementor-preview'] ) && (int) $_GET['elementor-preview'] === $template_id ) {
			continue;
		}

		if ( ! $uses_display_rules ) {
			return $template_id;
		}

		$raw_exclude = get_post_meta( $template_id, '_amna_template_exclude_ids', true );
		$exclude_ids = is_array( $raw_exclude ) ? array_map( 'intval', $raw_exclude ) : array();
		if ( $current_id > 0 && in_array( $current_id, $exclude_ids, true ) ) {
			continue;
		}

		$display_location = (string) get_post_meta( $template_id, '_amna_template_location', true );
		if ( '' === $display_location ) {
			$display_location = 'entire_site';
		}

		$raw_include = get_post_meta( $template_id, '_amna_template_include_ids', true );
		$include_ids = is_array( $raw_include ) ? array_map( 'intval', $raw_include ) : array();

		$matched  = false;
		$priority = 0;

		switch ( $display_location ) {
			case 'specific_pages':
				if ( $current_id > 0 && in_array( $current_id, $include_ids, true ) ) {
					$matched  = true;
					$priority = 3;
				}
				break;
			case 'front_page':
				if ( is_front_page() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'blog_page':
				if ( is_home() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'single_post':
				if ( is_singular( 'post' ) ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'all_pages':
				if ( is_page() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'archives':
				if ( is_archive() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'search':
				if ( is_search() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case '404':
				if ( is_404() ) {
					$matched  = true;
					$priority = 2;
				}
				break;
			case 'entire_site':
				$matched  = true;
				$priority = 1;
				break;
		}

		if ( $matched && $priority > $best_priority ) {
			$best_priority = $priority;
			$best_id       = $template_id;
		}
	}

	return $best_id;
}

/**
 * Render the active Elementor/WordPress template for a given location.
 *
 * @param string $location Location key: header, footer, blog, single.
 * @return bool True if an active template rendered non-empty content, false otherwise.
 */
function amna_render_builder_template( $location ) {
	$template_id = amna_get_active_template_id( $location );
	if ( $template_id <= 0 ) {
		return false;
	}

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->frontend ) ) {
		$content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true );
		if ( '' !== $content ) {
			echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return true;
		}
	}

	$post_content = (string) get_post_field( 'post_content', $template_id );
	if ( '' !== trim( $post_content ) ) {
		echo apply_filters( 'the_content', $post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return true;
	}

	return false;
}

/**
 * Load the amna_template preview wrapper from template-part/ instead of the theme root.
 *
 * @param string $template Resolved template file path.
 * @return string
 */
function amna_template_preview_file( $template ) {
	if ( is_singular( 'amna_template' ) ) {
		$preview = get_theme_file_path( 'template-part/single-amna-template.php' );
		if ( file_exists( $preview ) ) {
			return $preview;
		}
	}
	return $template;
}
add_filter( 'template_include', 'amna_template_preview_file' );

/**
 * Render the active Header builder template or fall back to the default theme header.
 */
function amna_render_header_output() {
	ob_start();
	$rendered = amna_render_builder_template( 'header' );
	$html     = ob_get_clean();
	if ( $rendered && '' !== $html ) {
		echo '<header id="amna-builder-header" class="amna-builder-header" role="banner">' . $html . '</header><!-- #amna-builder-header -->'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	$options       = get_option( 'amna_fields', array() );
	$header_layout = amna_get_option( $options, array( 'header', 'type' ), '1' );
	if ( '2' === (string) $header_layout ) {
		get_template_part( 'template-part/header', 'v2' );
		return;
	}
	get_template_part( 'template-part/header', 'v1' );
}
add_action( 'amna_header', 'amna_render_header_output' );

/**
 * Render the active Footer builder template or fall back to the default theme footer.
 */
function amna_render_footer_output() {
	ob_start();
	$rendered = amna_render_builder_template( 'footer' );
	$html     = ob_get_clean();
	if ( $rendered && '' !== $html ) {
		echo '<footer id="amna-builder-footer" class="amna-builder-footer" role="contentinfo">' . $html . '</footer><!-- #amna-builder-footer -->'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	?>
	<footer id="site-footer" role="contentinfo" class="header-footer-group">
		<?php get_template_part( 'template-part/footer-widgets' ); ?>
	</footer><!-- #site-footer -->
	<?php
	amna_footer_copyright_bar();
}
add_action( 'amna_footer', 'amna_render_footer_output' );

/**
 * Render an active Blog or Single Post builder template.
 *
 * @param string $location Location key: blog or single.
 * @return bool True if rendered, false to fall back to default theme markup.
 */
function amna_render_location_template( $location ) {
	if ( 'blog' === $location ) {
		ob_start();
		$rendered = amna_render_builder_template( 'blog' );
		$html     = ob_get_clean();
		if ( $rendered && '' !== $html ) {
			echo '<main id="amna-builder-blog" class="amna-builder-blog" role="main">' . $html . '</main><!-- #amna-builder-blog -->'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return true;
		}
		return false;
	}

	if ( 'single' === $location && amna_get_active_template_id( 'single' ) > 0 && have_posts() ) {
		ob_start();
		$rendered = false;
		while ( have_posts() ) :
			the_post();
			$rendered = amna_render_builder_template( 'single' );
		endwhile;
		$html = ob_get_clean();

		if ( $rendered && '' !== $html ) {
			echo '<main id="amna-builder-single" class="amna-builder-single" role="main">' . $html . '</main><!-- #amna-builder-single -->'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return true;
		}
		rewind_posts();
	}

	return false;
}