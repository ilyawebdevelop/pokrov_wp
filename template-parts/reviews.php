<?php
/**
 * Global block: reviews (CPT reviews).
 *
 * @package pokrov
 */

$pokrov_icons       = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label       = pokrov_option( 'reviews_label' );
$pokrov_title       = pokrov_option( 'reviews_title' );
$pokrov_stats       = pokrov_option( 'reviews_stats' );
$pokrov_about_descr = pokrov_option( 'reviews_about_descr' );
$pokrov_about_btn   = pokrov_option( 'reviews_about_btn_text' );
$pokrov_about_link  = pokrov_option( 'reviews_about_btn_link' );

if ( ! is_array( $pokrov_stats ) ) {
	$pokrov_stats = array();
}

$pokrov_query = new WP_Query(
	array(
		'post_type'      => 'reviews',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_query->have_posts() ) : ?>
<section class="reviews sect-p bg--gray bg-lg-white swiperW overflow-hidden">
  <div class="container">

    <?php if ( $pokrov_label || $pokrov_title ) : ?>
      <div class="sectHead grid align-end">
        <div class="col-xl-6">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-xl-6">
          <?php if ( $pokrov_title ) : ?>
            <h2 class="h2">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if ( $pokrov_query->have_posts() ) : ?>
      <div class="swiper reviewsSlider">
        <div class="swiper-wrapper">
          <?php
          while ( $pokrov_query->have_posts() ) :
            $pokrov_query->the_post();
            $pokrov_post_id = get_the_ID();
            $pokrov_type    = pokrov_post_meta( 'review_type', 'text', $pokrov_post_id );
            $pokrov_stars   = max( 1, min( 5, (int) pokrov_post_meta( 'review_stars', 5, $pokrov_post_id ) ) );
            $pokrov_source  = pokrov_post_meta( 'review_source', '', $pokrov_post_id );
            $pokrov_src_url = pokrov_post_meta( 'review_source_link', '', $pokrov_post_id );
            $pokrov_date    = pokrov_post_meta( 'review_date', '', $pokrov_post_id );
            $pokrov_text    = pokrov_post_meta( 'review_text', '', $pokrov_post_id );
            $pokrov_v_image = (int) pokrov_post_meta( 'review_video_image', 0, $pokrov_post_id );
            $pokrov_v_link  = pokrov_post_meta( 'review_video_link', '', $pokrov_post_id );
            ?>
            <div class="swiper-slide reviewsSlide">
              <?php if ( 'video' === $pokrov_type ) : ?>
                <div class="reviewsCard reviews-video-card">
                  <a href="<?php echo esc_url( $pokrov_v_link ? $pokrov_v_link : '#' ); ?>" class="reviews-video-card-image-wrap" data-fancybox>
                    <?php if ( $pokrov_v_image ) : ?>
                      <?php echo pokrov_image( $pokrov_v_image, 'full', array( 'alt' => 'image', 'class' => 'reviews-video-card-image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                    <div class="play-btn">
                      <svg>
                        <use xlink:href="<?php echo esc_url( $pokrov_icons . '#play' ); ?>"></use>
                      </svg>
                    </div>
                  </a>
                  <div class="reviews-video-card-content">
                    <div class="reviews-card-title">
                      <?php the_title(); ?>
                    </div>
                    <?php if ( $pokrov_text ) : ?>
                      <div class="color-black--70 fz-16">
                        <?php echo nl2br( esc_html( $pokrov_text ) ); ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php else : ?>
                <div class="reviewsCard text-card">
                  <a href="<?php echo esc_url( $pokrov_src_url ? $pokrov_src_url : '#' ); ?>" class="reviewsCardLink mb-24 mb-lg-16" target="_blank" rel="nofollow">
                    <span class="fw-medium fz-16 fz-lg-14"><?php echo esc_html( $pokrov_source ); ?></span>
                    <img src="<?php echo esc_url( pokrov_asset( 'img/icons/reviews-link.svg' ) ); ?>" alt="link">
                  </a>
                  <div class="reviews-card-title mb-15"><?php the_title(); ?></div>
                  <?php if ( $pokrov_text ) : ?>
                    <div class="cardText">
                      <div class="content content--hidden fz-16">
                        <p><?php echo nl2br( esc_html( $pokrov_text ) ); ?></p>
                      </div>
                      <button class="js-show-more" type="button">Читать весь отзыв</button>
                    </div>
                  <?php endif; ?>
                  <div class="reviewsCardStarsWrap">
                    <div class="reviewsAboutStars star_<?php echo esc_attr( $pokrov_stars ); ?>">
                      <?php for ( $pokrov_i = 0; $pokrov_i < 5; $pokrov_i++ ) : ?>
                        <svg>
                          <use xlink:href="<?php echo esc_url( $pokrov_icons . '#star' ); ?>"></use>
                        </svg>
                      <?php endfor; ?>
                    </div>
                    <?php if ( $pokrov_date ) : ?>
                      <span class="color-black--25 fw-medium fz-16 fz-lg-14"><?php echo esc_html( $pokrov_date ); ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          <?php endwhile; ?>
          <?php wp_reset_postdata(); ?>
        </div>
        <button class="navArrow navArrowPrev" type="button">
          <img src="<?php echo esc_url( pokrov_asset( 'img/icons/slider-prev.svg' ) ); ?>" alt="icon">
        </button>
        <button class="navArrow navArrowNext" type="button">
          <img src="<?php echo esc_url( pokrov_asset( 'img/icons/slider-next.svg' ) ); ?>" alt="icon">
        </button>
      </div>
    <?php endif; ?>

    <?php if ( $pokrov_about_descr || $pokrov_about_btn || ! empty( $pokrov_stats ) ) : ?>
      <div class="reviewsAbout">
        <div class="grid gap-0">
          <div class="col-xl-6 reviewsAboutL">
            <?php if ( $pokrov_about_descr ) : ?>
              <div class="fz-24 fw-medium mb-45 mb-xl-20 reviewsAboutDescr d-none d-lg-block">
                <?php echo nl2br( esc_html( $pokrov_about_descr ) ); ?>
              </div>
            <?php endif; ?>
            <?php if ( $pokrov_about_btn ) : ?>
              <a href="<?php echo esc_url( $pokrov_about_link ? $pokrov_about_link : '#' ); ?>" class="button button--green w-sm-100 justify-between">
                <?php echo esc_html( $pokrov_about_btn ); ?>
                <svg>
                  <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
                </svg>
              </a>
            <?php endif; ?>
          </div>
          <div class="col-xl-6 reviewsAboutR">
            <?php if ( ! empty( $pokrov_stats ) ) : ?>
              <div class="reviewsAboutStat">
                <ul>
                  <?php foreach ( $pokrov_stats as $pokrov_stat ) : ?>
                    <?php
                    $pokrov_stat_rating = isset( $pokrov_stat['rating'] ) ? $pokrov_stat['rating'] : '';
                    $pokrov_stat_stars  = isset( $pokrov_stat['stars'] ) ? max( 1, min( 5, (int) $pokrov_stat['stars'] ) ) : 5;
                    $pokrov_stat_logo   = isset( $pokrov_stat['logo'] ) ? (int) $pokrov_stat['logo'] : 0;
                    $pokrov_stat_link   = isset( $pokrov_stat['link'] ) ? $pokrov_stat['link'] : '';
                    ?>
                    <li class="reviewsAboutStatItem">
                      <?php if ( $pokrov_stat_rating ) : ?>
                        <div class="reviewsAboutNum">
                          <?php echo esc_html( $pokrov_stat_rating ); ?>
                        </div>
                      <?php endif; ?>
                      <div class="reviewsAboutStars star_<?php echo esc_attr( $pokrov_stat_stars ); ?>">
                        <?php for ( $pokrov_i = 0; $pokrov_i < 5; $pokrov_i++ ) : ?>
                          <svg>
                            <use xlink:href="<?php echo esc_url( $pokrov_icons . '#star' ); ?>"></use>
                          </svg>
                        <?php endfor; ?>
                      </div>
                      <?php if ( $pokrov_stat_logo ) : ?>
                        <a href="<?php echo esc_url( $pokrov_stat_link ? $pokrov_stat_link : '#' ); ?>" class="reviewsAboutLogo" target="_blank" rel="nofollow">
                          <?php echo pokrov_image( $pokrov_stat_logo, 'full', array( 'alt' => 'logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>
<?php endif; ?>
