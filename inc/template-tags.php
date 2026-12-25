<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package pokrov
 */

if ( ! function_exists( 'pokrov_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function pokrov_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'pokrov' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'pokrov_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function pokrov_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'pokrov' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'pokrov_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function pokrov_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'pokrov' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'pokrov' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'pokrov' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'pokrov' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'pokrov' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'pokrov' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'pokrov_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function pokrov_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

if ( ! function_exists( 'pokrov_option' ) ) :
	/**
	 * Get Carbon Fields theme option.
	 *
	 * @param string $key Option key.
	 * @return mixed
	 */
	function pokrov_option( $key ) {
		if ( function_exists( 'carbon_get_theme_option' ) ) {
			return carbon_get_theme_option( $key );
		}

		return '';
	}
endif;

if ( ! function_exists( 'pokrov_post_meta' ) ) :
	/**
	 * Get Carbon Fields post meta with fallback.
	 *
	 * @param string   $key     Meta key.
	 * @param mixed    $default Default value.
	 * @param int|null $post_id Post ID.
	 * @return mixed
	 */
	function pokrov_post_meta( $key, $default = '', $post_id = null ) {
		$post_id = $post_id ? (int) $post_id : get_the_ID();

		if ( function_exists( 'carbon_get_post_meta' ) && $post_id ) {
			$value = carbon_get_post_meta( $post_id, $key );
			if ( ! empty( $value ) ) {
				return $value;
			}
		}

		return $default;
	}
endif;

if ( ! function_exists( 'pokrov_front_page_id' ) ) :
	/**
	 * Get front page ID. Used by shared blocks that pull content from the main page.
	 *
	 * @return int
	 */
	function pokrov_front_page_id() {
		if ( is_front_page() ) {
			return (int) get_the_ID();
		}

		$page_on_front = (int) get_option( 'page_on_front' );

		return $page_on_front ? $page_on_front : (int) get_the_ID();
	}
endif;

if ( ! function_exists( 'pokrov_image' ) ) :
	/**
	 * Render attachment image from Carbon Fields image field (attachment ID).
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $size          Image size.
	 * @param array  $attr          Image attributes.
	 * @return string
	 */
	function pokrov_image( $attachment_id, $size = 'full', $attr = array() ) {
		$attachment_id = (int) $attachment_id;

		if ( ! $attachment_id ) {
			return '';
		}

		return wp_get_attachment_image( $attachment_id, $size, false, $attr );
	}
endif;

if ( ! function_exists( 'pokrov_asset' ) ) :
	/**
	 * Get theme asset URL.
	 *
	 * @param string $path Asset path relative to /assets/.
	 * @return string
	 */
	function pokrov_asset( $path = '' ) {
		return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
	}
endif;

if ( ! function_exists( 'pokrov_tel_href' ) ) :
	/**
	 * Build tel: link from phone string.
	 *
	 * @param string $phone Phone number.
	 * @return string
	 */
	function pokrov_tel_href( $phone ) {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
	}
endif;

if ( ! function_exists( 'pokrov_header_menu_fallback' ) ) :
	/**
	 * Fallback for the header menu when no menu is assigned.
	 */
	function pokrov_header_menu_fallback() {
		echo '<ul>';
		wp_list_pages(
			array(
				'title_li' => '',
				'depth'    => 1,
			)
		);
		echo '</ul>';
	}
endif;
