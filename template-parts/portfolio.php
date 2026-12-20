<?php
/**
 * Global block: portfolio (CPT portfolio).
 *
 * @package pokrov
 */

$pokrov_icons = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label = pokrov_option( 'portfolio_label' );
$pokrov_title = pokrov_option( 'portfolio_title' );

$pokrov_query = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_query->have_posts() ) : ?>
<section class="portfolio sect-p bg--gray swiperW overflow-hidden">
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
      <div class="swiper portfolio-slider">
        <div class="swiper-wrapper">
          <?php
          while ( $pokrov_query->have_posts() ) :
            $pokrov_query->the_post();
            $pokrov_post_id     = get_the_ID();
            $pokrov_num         = pokrov_post_meta( 'portfolio_num', '', $pokrov_post_id );
            $pokrov_situation   = pokrov_post_meta( 'portfolio_situation', '', $pokrov_post_id );
            $pokrov_what_done   = pokrov_post_meta( 'portfolio_what_done', '', $pokrov_post_id );
            $pokrov_result      = pokrov_post_meta( 'portfolio_result', '', $pokrov_post_id );
            $pokrov_doc_preview = (int) pokrov_post_meta( 'portfolio_doc_preview', 0, $pokrov_post_id );
            $pokrov_doc_full    = (int) pokrov_post_meta( 'portfolio_doc_full', 0, $pokrov_post_id );
            $pokrov_avatar      = (int) pokrov_post_meta( 'portfolio_avatar', 0, $pokrov_post_id );
            $pokrov_person_name = pokrov_post_meta( 'portfolio_person_name', '', $pokrov_post_id );
            $pokrov_person_role = pokrov_post_meta( 'portfolio_person_role', '', $pokrov_post_id );
            $pokrov_btn         = pokrov_post_meta( 'portfolio_btn_text', '', $pokrov_post_id );

            $pokrov_preview_url = $pokrov_doc_preview ? wp_get_attachment_image_url( $pokrov_doc_preview, 'full' ) : '';
            $pokrov_full_url    = $pokrov_doc_full ? wp_get_attachment_image_url( $pokrov_doc_full, 'full' ) : $pokrov_preview_url;
            ?>
            <div class="swiper-slide">
              <div class="portfolio-card">
                <?php if ( $pokrov_num ) : ?>
                  <div class="portfolio-card-num">
                    <?php echo esc_html( $pokrov_num ); ?>
                  </div>
                <?php endif; ?>
                <div class="portfolio-card-title">
                  <?php the_title(); ?>
                </div>
                <?php if ( $pokrov_situation || $pokrov_what_done || $pokrov_result ) : ?>
                  <div class="portfolio-card-result">
                    <?php if ( $pokrov_situation ) : ?>
                      <div class="portfolio-card-block">
                        <div class="portfolio-card-block-title">Ситуация</div>
                        <div class="content"><p><?php echo nl2br( esc_html( $pokrov_situation ) ); ?></p></div>
                      </div>
                    <?php endif; ?>
                    <?php if ( $pokrov_what_done ) : ?>
                      <div class="portfolio-card-block">
                        <div class="portfolio-card-block-title">Что сделали</div>
                        <div class="content"><p><?php echo nl2br( esc_html( $pokrov_what_done ) ); ?></p></div>
                      </div>
                    <?php endif; ?>
                    <?php if ( $pokrov_result ) : ?>
                      <div class="portfolio-card-block">
                        <div class="portfolio-card-block-title">Результат</div>
                        <div class="content"><p><?php echo nl2br( esc_html( $pokrov_result ) ); ?></p></div>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
                <?php if ( $pokrov_preview_url ) : ?>
                  <div class="portfolio-card-image-wrap">
                    <a href="<?php echo esc_url( $pokrov_full_url ? $pokrov_full_url : '#' ); ?>" class="portfolio-card-image" data-fancybox="porfolio-gal">
                      <?php echo pokrov_image( $pokrov_doc_preview, 'full', array( 'alt' => 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                      <div class="eye">
                        <svg>
                          <use xlink:href="<?php echo esc_url( $pokrov_icons . '#eye' ); ?>"></use>
                        </svg>
                      </div>
                    </a>
                  </div>
                <?php endif; ?>
                <div class="portfolio-card-footer">
                  <?php if ( $pokrov_avatar || $pokrov_person_name || $pokrov_person_role ) : ?>
                    <div class="portfolio-card-person">
                      <?php if ( $pokrov_avatar ) : ?>
                        <?php echo pokrov_image( $pokrov_avatar, 'full', array( 'alt' => 'avatar', 'class' => 'portfolio-card-avatar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                      <?php endif; ?>
                      <div class="portfolio-card-person-content">
                        <?php if ( $pokrov_person_name ) : ?>
                          <div class="portfolio-card-person-title"><?php echo esc_html( $pokrov_person_name ); ?></div>
                        <?php endif; ?>
                        <?php if ( $pokrov_person_role ) : ?>
                          <div class="portfolio-card-person-text"><?php echo esc_html( $pokrov_person_role ); ?></div>
                        <?php endif; ?>
                      </div>
                    </div>
                  <?php endif; ?>
                  <?php if ( $pokrov_btn ) : ?>
                    <button class="button button--green w-sm-100" data-fancybox data-src="#modalOrder">
                      <?php echo esc_html( $pokrov_btn ); ?>
                      <svg>
                        <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
                      </svg>
                    </button>
                  <?php endif; ?>
                </div>
              </div>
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

  </div>
</section>
<?php endif; ?>
