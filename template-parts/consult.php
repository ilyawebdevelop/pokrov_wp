<?php
/**
 * Global block: consult.
 *
 * @package pokrov
 */

$pokrov_icons        = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id        = (int) pokrov_option( 'consult_bg' );
$pokrov_bg_url       = $pokrov_bg_id ? wp_get_attachment_image_url( $pokrov_bg_id, 'full' ) : '';
$pokrov_bg_sm_id     = (int) pokrov_option( 'consult_bg_sm' );
$pokrov_bg_sm_url    = $pokrov_bg_sm_id ? wp_get_attachment_image_url( $pokrov_bg_sm_id, 'full' ) : '';
$pokrov_label        = pokrov_option( 'consult_label' );
$pokrov_title        = pokrov_option( 'consult_title' );
$pokrov_descr        = pokrov_option( 'consult_descr' );
$pokrov_phone        = pokrov_option( 'consult_phone' );
$pokrov_socials      = pokrov_option( 'consult_socials' );
$pokrov_form         = pokrov_option( 'consult_form_shortcode' );

if ( ! is_array( $pokrov_socials ) ) {
	$pokrov_socials = array();
}
?>
<section class="consult sect-p relative">
  <?php if ( $pokrov_bg_url ) : ?>
    <img src="<?php echo esc_url( $pokrov_bg_url ); ?>" alt="image" class="sectImage d-none d-md-block">
  <?php endif; ?>
  <?php if ( $pokrov_bg_sm_url ) : ?>
    <div class="d-block d-md-none sectImageWrap">
      <img src="<?php echo esc_url( $pokrov_bg_sm_url ); ?>" alt="image" class="sectImage">
    </div>
  <?php endif; ?>

  <div class="container relative">
    <?php if ( $pokrov_label ) : ?>
      <div class="text--white-25 sect-name mb-60">
        <?php echo esc_html( $pokrov_label ); ?>
      </div>
    <?php endif; ?>
    <div class="grid">
      <div class="col-12 col-lg-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="h2 mb-35 mb-lg-24 text--white">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
        <?php if ( $pokrov_descr ) : ?>
          <div class="consultDescr fw-medium text--white-75">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </div>
        <?php endif; ?>
        <?php if ( $pokrov_phone || ! empty( $pokrov_socials ) ) : ?>
          <div class="consultSocials">
            <?php if ( $pokrov_phone ) : ?>
              <a href="<?php echo esc_url( pokrov_tel_href( $pokrov_phone ) ); ?>" class="consultPhone"><?php echo esc_html( $pokrov_phone ); ?></a>
            <?php endif; ?>
            <?php if ( ! empty( $pokrov_socials ) ) : ?>
              <ul>
                <?php foreach ( $pokrov_socials as $pokrov_social ) : ?>
                  <?php
                  $pokrov_social_icon = isset( $pokrov_social['icon'] ) ? $pokrov_social['icon'] : '';
                  $pokrov_social_link = isset( $pokrov_social['link'] ) ? $pokrov_social['link'] : '';
                  ?>
                  <?php if ( $pokrov_social_icon ) : ?>
                    <li>
                      <a href="<?php echo esc_url( $pokrov_social_link ? $pokrov_social_link : '#' ); ?>" target="_blank" rel="nofollow">
                        <svg>
                          <use xlink:href="<?php echo esc_url( $pokrov_icons . '#' . $pokrov_social_icon ); ?>"></use>
                        </svg>
                      </a>
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-12 col-lg-6">
        <?php if ( $pokrov_form ) : ?>
          <div class="consultForm form">
            <?php echo do_shortcode( $pokrov_form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>
