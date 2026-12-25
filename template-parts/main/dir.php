<?php
/**
 * Main page: director section.
 *
 * @package pokrov
 */

$pokrov_icons         = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_post_id       = pokrov_front_page_id();
$pokrov_dir_image_id  = (int) pokrov_post_meta( 'main_dir_image', 0, $pokrov_post_id );
$pokrov_dir_image_sm  = (int) pokrov_post_meta( 'main_dir_image_sm', 0, $pokrov_post_id );
$pokrov_label         = pokrov_post_meta( 'main_dir_label', '', $pokrov_post_id );
$pokrov_name          = pokrov_post_meta( 'main_dir_name', '', $pokrov_post_id );
$pokrov_quote         = pokrov_post_meta( 'main_dir_quote', '', $pokrov_post_id );
$pokrov_video_link    = pokrov_post_meta( 'main_dir_video_link', '', $pokrov_post_id );
?>
<section class="dir sect-p relative">
  <?php if ( $pokrov_dir_image_id ) : ?>
    <?php echo pokrov_image( $pokrov_dir_image_id, 'full', array( 'alt' => 'image', 'class' => 'sectImage d-none d-sm-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
  <?php if ( $pokrov_dir_image_sm ) : ?>
    <?php echo pokrov_image( $pokrov_dir_image_sm, 'full', array( 'alt' => 'image', 'class' => 'sectImage d-block d-sm-none' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
  <div class="container relative z-1">
    <div class="grid">
      <div class="col-xl-6">
        <div class="dirPlayBtnWrap">
          <div class="d-flex flex-column">
            <?php if ( $pokrov_label ) : ?>
              <div class="sect-name text--white mb-lg-5 mb-15 fz-16 fz-lg-14"><?php echo esc_html( $pokrov_label ); ?></div>
            <?php endif; ?>
            <?php if ( $pokrov_name ) : ?>
              <div class="fz-32 fw-medium text--white">
                <?php echo esc_html( $pokrov_name ); ?>
              </div>
            <?php endif; ?>
          </div>
          <a href="<?php echo esc_url( $pokrov_video_link ? $pokrov_video_link : '#' ); ?>" class="play-btn w-128" type="button" data-fancybox>
            <svg>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#play' ); ?>"></use>
            </svg>
          </a>

        </div>

        <?php if ( $pokrov_quote ) : ?>
          <div class="fz-32 fz-lg-20 fw-medium text--white-50">
            <?php echo nl2br( esc_html( $pokrov_quote ) ); ?>
          </div>
        <?php endif; ?>


      </div>
    </div>
  </div>
</section>
