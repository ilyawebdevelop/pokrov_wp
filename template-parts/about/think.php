<?php
/**
 * About page: experts opinion section.
 *
 * @package pokrov
 */

$pokrov_icons = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label = pokrov_post_meta( 'about_think_label' );
$pokrov_title = pokrov_post_meta( 'about_think_title' );
$pokrov_descr = pokrov_post_meta( 'about_think_descr' );
$pokrov_items = pokrov_post_meta( 'about_think_items' );

if ( ! is_array( $pokrov_items ) ) {
	$pokrov_items = array();
}
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_items ) ) : ?>
<section class="think swiperW sect-p bg--gray">
  <div class="container">

    <?php if ( $pokrov_label || $pokrov_title || $pokrov_descr ) : ?>
      <div class="grid align-center sectHead">
        <div class="col-xl-4">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-xl-8">
          <?php if ( $pokrov_title ) : ?>
            <h2 class="h2 mb-24">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
          <?php if ( $pokrov_descr ) : ?>
            <div class="fw-medium sectDescr color-black--70">
              <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if ( ! empty( $pokrov_items ) ) : ?>
      <div class="swiper thinkSlider">
        <div class="swiper-wrapper">
          <?php
          foreach ( $pokrov_items as $pokrov_item ) :
            $pokrov_item_logo      = isset( $pokrov_item['logo'] ) ? (int) $pokrov_item['logo'] : 0;
            $pokrov_item_title     = isset( $pokrov_item['title'] ) ? $pokrov_item['title'] : '';
            $pokrov_item_descr     = isset( $pokrov_item['descr'] ) ? $pokrov_item['descr'] : '';
            $pokrov_item_link      = isset( $pokrov_item['link'] ) ? $pokrov_item['link'] : '';
            $pokrov_item_link_text = isset( $pokrov_item['link_text'] ) && $pokrov_item['link_text'] ? $pokrov_item['link_text'] : esc_html__( 'Читать материал', 'pokrov' );
            ?>
            <div class="swiper-slide thinkSlide">
              <?php if ( $pokrov_item_logo ) : ?>
                <?php echo pokrov_image( $pokrov_item_logo, 'full', array( 'alt' => 'logo', 'class' => 'thinkSlideLogo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <?php endif; ?>
              <?php if ( $pokrov_item_title ) : ?>
                <?php if ( $pokrov_item_link ) : ?>
                  <a href="<?php echo esc_url( $pokrov_item_link ); ?>" class="thinkSlideTitle" target="_blank" rel="noopener noreferrer">
                    <?php echo nl2br( esc_html( $pokrov_item_title ) ); ?>
                  </a>
                <?php else : ?>
                  <div class="thinkSlideTitle">
                    <?php echo nl2br( esc_html( $pokrov_item_title ) ); ?>
                  </div>
                <?php endif; ?>
              <?php endif; ?>
              <?php if ( $pokrov_item_descr ) : ?>
                <div class="thinkSlideDescr">
                  <?php echo nl2br( esc_html( $pokrov_item_descr ) ); ?>
                </div>
              <?php endif; ?>
              <?php if ( $pokrov_item_link ) : ?>
                <a href="<?php echo esc_url( $pokrov_item_link ); ?>" class="thinkSlideLink" target="_blank" rel="noopener noreferrer">
                  <?php echo esc_html( $pokrov_item_link_text ); ?>
                </a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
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
