<?php
/**
 * About page: media section.
 *
 * @package pokrov
 */

$pokrov_label = pokrov_post_meta( 'about_media_label' );
$pokrov_title = pokrov_post_meta( 'about_media_title' );
$pokrov_descr = pokrov_post_meta( 'about_media_descr' );
$pokrov_logos = pokrov_post_meta( 'about_media_logos' );

if ( ! is_array( $pokrov_logos ) ) {
	$pokrov_logos = array();
}
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_logos ) ) : ?>
<section class="about-media sect-p relative z-1">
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

    <?php if ( ! empty( $pokrov_logos ) ) : ?>
      <div class="about-media-grid">
        <?php foreach ( $pokrov_logos as $pokrov_logo_id ) : ?>
          <?php $pokrov_logo_id = (int) $pokrov_logo_id; ?>
          <?php if ( $pokrov_logo_id ) : ?>
            <div class="about-media-logo">
              <?php echo pokrov_image( $pokrov_logo_id, 'full', array( 'alt' => 'logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
