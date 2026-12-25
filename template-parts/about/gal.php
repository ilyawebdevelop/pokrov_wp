<?php
/**
 * About page: gallery section.
 *
 * @package pokrov
 */

$pokrov_label   = pokrov_post_meta( 'about_gal_label' );
$pokrov_title   = pokrov_post_meta( 'about_gal_title' );
$pokrov_descr   = pokrov_post_meta( 'about_gal_descr' );
$pokrov_sliders = pokrov_post_meta( 'about_gal_sliders' );
$pokrov_btn     = pokrov_post_meta( 'about_gal_btn_text' );

if ( ! is_array( $pokrov_sliders ) ) {
	$pokrov_sliders = array();
}

// Оставляем только слайдеры с изображениями и приводим ID к int.
$pokrov_gallery_sliders = array();
$pokrov_first_image_url = '';

foreach ( $pokrov_sliders as $pokrov_slider ) {
	$pokrov_images = isset( $pokrov_slider['images'] ) && is_array( $pokrov_slider['images'] ) ? $pokrov_slider['images'] : array();
	$pokrov_images = array_values( array_filter( array_map( 'intval', $pokrov_images ) ) );

	if ( empty( $pokrov_images ) ) {
		continue;
	}

	if ( ! $pokrov_first_image_url ) {
		$pokrov_first_image_url = wp_get_attachment_image_url( $pokrov_images[0], 'full' );
	}

	$pokrov_gallery_sliders[] = $pokrov_images;
}

$pokrov_sliders_count = count( $pokrov_gallery_sliders );
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_descr || $pokrov_sliders_count ) : ?>
<section class="about-gal sect-p relative z-1">
  <div class="container">
    <div class="grid align-center sectHead">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name color-black--25"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="h2 fz-64 mb-30 mb-lg-24">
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
  </div>

  <?php if ( $pokrov_sliders_count ) : ?>
    <div class="galSliderW">
      <?php foreach ( $pokrov_gallery_sliders as $pokrov_slider_index => $pokrov_images ) : ?>
        <div class="swiper galSlider">
          <div class="swiper-wrapper">
            <?php foreach ( $pokrov_images as $pokrov_image_id ) : ?>
              <?php $pokrov_image_url = wp_get_attachment_image_url( $pokrov_image_id, 'full' ); ?>
              <?php if ( $pokrov_image_url ) : ?>
                <a href="<?php echo esc_url( $pokrov_image_url ); ?>" class="swiper-slide" data-fancybox="about-gal">
                  <?php echo pokrov_image( $pokrov_image_id, 'full', array( 'alt' => 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>

          <?php if ( ( $pokrov_slider_index + 1 ) === $pokrov_sliders_count && $pokrov_btn && $pokrov_first_image_url ) : ?>
            <a href="<?php echo esc_url( $pokrov_first_image_url ); ?>" class="button button--green mx-auto about-gal-more-btn w-sm-100" data-fancybox="about-gal">
              <?php echo esc_html( $pokrov_btn ); ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php endif; ?>
