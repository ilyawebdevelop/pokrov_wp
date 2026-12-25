<?php
/**
 * Bank page: help (what is bankruptcy) section.
 *
 * @package pokrov
 */

$pokrov_icons       = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id       = (int) pokrov_post_meta( 'bank_help_bg' );
$pokrov_bg_sm_id    = (int) pokrov_post_meta( 'bank_help_bg_sm' );
$pokrov_label       = pokrov_post_meta( 'bank_help_label' );
$pokrov_title       = pokrov_post_meta( 'bank_help_title' );
$pokrov_descr       = pokrov_post_meta( 'bank_help_descr' );
$pokrov_count       = pokrov_post_meta( 'bank_help_count' );
$pokrov_count_descr = pokrov_post_meta( 'bank_help_count_descr' );
$pokrov_video_image = (int) pokrov_post_meta( 'bank_help_video_image' );
$pokrov_video_link  = pokrov_post_meta( 'bank_help_video_link' );
$pokrov_video_descr = pokrov_post_meta( 'bank_help_video_descr' );
?>
<?php if ( $pokrov_bg_id || $pokrov_bg_sm_id || $pokrov_label || $pokrov_title || $pokrov_descr || $pokrov_count || $pokrov_count_descr || $pokrov_video_image || $pokrov_video_link || $pokrov_video_descr ) : ?>
<section class="help bankrot-help sect-p relative help--linear">
  <?php if ( $pokrov_bg_id ) : ?>
    <?php echo pokrov_image( $pokrov_bg_id, 'full', array( 'alt' => 'image', 'class' => 'sectImage d-none d-sm-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
  <?php if ( $pokrov_bg_sm_id ) : ?>
    <?php echo pokrov_image( $pokrov_bg_sm_id, 'full', array( 'alt' => 'image', 'class' => 'sectImage d-block d-sm-none' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
  <div class="container relative z-1">

    <div class="grid align-center mb-85">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name text--white-25"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <div class="bankrot-help-content">
          <?php if ( $pokrov_title ) : ?>
            <h2 class="h2 h2--lg mb-30 mb-lg-24 text--white">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
          <?php if ( $pokrov_descr ) : ?>
            <p class="fw-medium text--white-70">
              <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
            </p>
          <?php endif; ?>
        </div>

      </div>
    </div>

    <div class="grid helpFooter">
      <div class="col-xl-6">
        <?php if ( $pokrov_count || $pokrov_count_descr ) : ?>
          <div class="helpCountWrap">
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
<?php endif; ?>
