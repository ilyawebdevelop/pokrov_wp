<?php
/**
 * Main page: intro section.
 *
 * @package pokrov
 */

$pokrov_intro_bg_id    = (int) pokrov_post_meta( 'main_intro_bg' );
$pokrov_intro_bg_url   = $pokrov_intro_bg_id ? wp_get_attachment_image_url( $pokrov_intro_bg_id, 'full' ) : '';
$pokrov_intro_descr    = pokrov_post_meta( 'main_intro_descr' );
$pokrov_intro_subtitle = pokrov_post_meta( 'main_intro_subtitle' );
$pokrov_intro_accent   = pokrov_post_meta( 'main_intro_subtitle_accent' );
$pokrov_intro_title    = pokrov_post_meta( 'main_intro_title' );
$pokrov_intro_btn_text = pokrov_post_meta( 'main_intro_btn_text' );

$pokrov_intro_style = $pokrov_intro_bg_url ? ' style="background-image: url(\'' . esc_url( $pokrov_intro_bg_url ) . '\');"' : '';
?>
<section class="intro intro-main sect-p"<?php echo $pokrov_intro_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
  <div class="container">
    <?php if ( $pokrov_intro_descr ) : ?>
      <div class="intro-main-descr text--white-70">
        <?php echo nl2br( esc_html( $pokrov_intro_descr ) ); ?>
      </div>
    <?php endif; ?>
    <div class="grid">
      <div class="col-xl-4">
        <?php if ( $pokrov_intro_subtitle || $pokrov_intro_accent ) : ?>
          <div class="intro-main-subtitle text--white">
            <?php echo esc_html( $pokrov_intro_subtitle ); ?>
            <?php if ( $pokrov_intro_accent ) : ?>
              <span><?php echo esc_html( $pokrov_intro_accent ); ?></span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-xl-8">
        <div class="d-flex flex-column">
          <?php if ( $pokrov_intro_title ) : ?>
            <h1 class="intro-title text--white">
              <?php echo nl2br( esc_html( $pokrov_intro_title ) ); ?>
            </h1>
          <?php endif; ?>
          <?php if ( $pokrov_intro_btn_text ) : ?>
            <button class="button button--brown d-none d-lg-flex" data-fancybox data-src="#modalOrder">
              <?php echo esc_html( $pokrov_intro_btn_text ); ?>
              <svg>
                <use xlink:href="<?php echo esc_url( pokrov_asset( 'img/icons/icons.svg' ) . '#arrow-btn' ); ?>"></use>
              </svg>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php if ( $pokrov_intro_btn_text ) : ?>
      <button class="button button--brown d-flex d-lg-none" data-fancybox data-src="#modalOrder">
        <?php echo esc_html( $pokrov_intro_btn_text ); ?>
        <svg>
          <use xlink:href="<?php echo esc_url( pokrov_asset( 'img/icons/icons.svg' ) . '#arrow-btn' ); ?>"></use>
        </svg>
      </button>
    <?php endif; ?>
  </div>
</section>
