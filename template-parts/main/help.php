<?php
/**
 * Main page: bankruptcy (help) section.
 *
 * @package pokrov
 */

$pokrov_icons         = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_url        = (int) pokrov_post_meta( 'main_help_bg' ) ? wp_get_attachment_image_url( (int) pokrov_post_meta( 'main_help_bg' ), 'full' ) : '';
$pokrov_video_image   = (int) pokrov_post_meta( 'main_help_video_image' );
$pokrov_label         = pokrov_post_meta( 'main_help_label' );
$pokrov_title         = pokrov_post_meta( 'main_help_title' );
$pokrov_descr         = pokrov_post_meta( 'main_help_descr' );
$pokrov_count         = pokrov_post_meta( 'main_help_count' );
$pokrov_count_descr   = pokrov_post_meta( 'main_help_count_descr' );
$pokrov_btn_text      = pokrov_post_meta( 'main_help_btn_text' );
$pokrov_btn_mobile    = pokrov_post_meta( 'main_help_btn_text_mobile' );
$pokrov_video_link    = pokrov_post_meta( 'main_help_video_link' );
$pokrov_video_descr   = pokrov_post_meta( 'main_help_video_descr' );
?>
<section class="help help--white sect-p relative">

  <?php if ( $pokrov_bg_url ) : ?>
    <img src="<?php echo esc_url( $pokrov_bg_url ); ?>" alt="image" class="sectImage">
  <?php endif; ?>
  <div class="helpLgLinear"></div>
  <div class="container relative">

    <div class="grid align-center mb-150">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name sect-name--black-25"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="h2 h2--lg mb-30">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
        <?php if ( $pokrov_descr ) : ?>
          <p class="color-black--70 fw-medium">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid helpFooter">
      <div class="col-xl-6">

        <?php if ( $pokrov_count || $pokrov_count_descr ) : ?>
          <div class="helpStat">
            <?php if ( $pokrov_count ) : ?>
              <div class="help-count">
                <?php echo esc_html( $pokrov_count ); ?>
              </div>
            <?php endif; ?>

            <?php if ( $pokrov_count_descr ) : ?>
              <div class="fz-24 text--white mb-45 helpCountDescr">
                <?php echo nl2br( esc_html( $pokrov_count_descr ) ); ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ( $pokrov_btn_text || $pokrov_btn_mobile ) : ?>
          <button class="button button--green helpButton">
            <span class="d-lg-none"><?php echo esc_html( $pokrov_btn_mobile ? $pokrov_btn_mobile : $pokrov_btn_text ); ?></span>
            <span class="d-none d-lg-block"><?php echo esc_html( $pokrov_btn_text ? $pokrov_btn_text : $pokrov_btn_mobile ); ?></span>
            <svg>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
            </svg>
          </button>
        <?php endif; ?>

      </div>
      <div class="col-xl-6 d-none d-lg-block">

        <div class="help-video-card">
          <a href="<?php echo esc_url( $pokrov_video_link ? $pokrov_video_link : '#' ); ?>" class="help-video-card-image-wrap" data-fancybox>
            <?php if ( $pokrov_video_image ) : ?>
              <?php echo pokrov_image( $pokrov_video_image, 'full', array( 'alt' => 'image', 'class' => 'help-video-card-image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php endif; ?>
            <div class="play-btn">
              <svg>
                <use xlink:href="<?php echo esc_url( $pokrov_icons . '#play' ); ?>"></use>
              </svg>
            </div>
          </a>
          <div class="help-video-card-content">
            <img class="help-video-card-icon" src="<?php echo esc_url( pokrov_asset( 'img/help/icon-1.svg' ) ); ?>" alt="icon">
            <?php if ( $pokrov_video_descr ) : ?>
              <div class="fw-medium help-video-card-descr">
                <?php echo nl2br( esc_html( $pokrov_video_descr ) ); ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>
