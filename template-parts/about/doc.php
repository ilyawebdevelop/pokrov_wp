<?php
/**
 * About page: documents section.
 *
 * @package pokrov
 */

$pokrov_label        = pokrov_post_meta( 'about_doc_label' );
$pokrov_descr        = pokrov_post_meta( 'about_doc_descr' );
$pokrov_descr_mobile = pokrov_post_meta( 'about_doc_descr_mobile' );
$pokrov_docs         = pokrov_post_meta( 'about_doc_items' );

if ( ! is_array( $pokrov_docs ) ) {
	$pokrov_docs = array();
}

$pokrov_docs = array_values( array_filter( array_map( 'intval', $pokrov_docs ) ) );

if ( ! $pokrov_descr_mobile ) {
	$pokrov_descr_mobile = $pokrov_descr;
}
?>
<?php if ( $pokrov_label || $pokrov_descr || $pokrov_descr_mobile || ! empty( $pokrov_docs ) ) : ?>
<section class="doc swiperW sect-p">
  <div class="container">

    <?php if ( $pokrov_label || $pokrov_descr || $pokrov_descr_mobile ) : ?>
      <div class="grid align-end sectHead mb-95 mb-lg-24">
        <div class="col-xl-4">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-xl-8">
          <div class="fw-medium sectDescr">
            <?php if ( $pokrov_descr ) : ?>
              <span class="d-none d-md-block">
                <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
              </span>
            <?php endif; ?>
            <?php if ( $pokrov_descr_mobile ) : ?>
              <span class="d-block d-md-none">
                <?php echo nl2br( esc_html( $pokrov_descr_mobile ) ); ?>
              </span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if ( ! empty( $pokrov_docs ) ) : ?>
      <div class="swiper docSlider">
        <div class="swiper-wrapper">
          <?php foreach ( $pokrov_docs as $pokrov_doc_id ) : ?>
            <?php $pokrov_doc_url = wp_get_attachment_image_url( $pokrov_doc_id, 'full' ); ?>
            <?php if ( $pokrov_doc_url ) : ?>
              <a href="<?php echo esc_url( $pokrov_doc_url ); ?>" class="swiper-slide docSlide" data-fancybox="doc">
                <?php echo pokrov_image( $pokrov_doc_id, 'full', array( 'alt' => 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              </a>
            <?php endif; ?>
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
