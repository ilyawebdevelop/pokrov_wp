<?php
/**
 * Bank page: stages (debts relief) section.
 *
 * @package pokrov
 */

$pokrov_icons        = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_banner_bg    = (int) pokrov_post_meta( 'bank_steps_banner_bg' );
$pokrov_banner_url   = $pokrov_banner_bg ? wp_get_attachment_image_url( $pokrov_banner_bg, 'full' ) : '';
$pokrov_banner_title = pokrov_post_meta( 'bank_steps_banner_title' );
$pokrov_banner_descr = pokrov_post_meta( 'bank_steps_banner_descr' );
$pokrov_banner_btn   = pokrov_post_meta( 'bank_steps_banner_btn_text' );
$pokrov_label        = pokrov_post_meta( 'bank_steps_label' );
$pokrov_title        = pokrov_post_meta( 'bank_steps_title' );
$pokrov_descr        = pokrov_post_meta( 'bank_steps_descr' );
$pokrov_cons_title   = pokrov_post_meta( 'bank_steps_cons_title' );
$pokrov_cons_items   = pokrov_post_meta( 'bank_steps_cons_items' );
$pokrov_opp_title    = pokrov_post_meta( 'bank_steps_opp_title' );
$pokrov_opp_items    = pokrov_post_meta( 'bank_steps_opp_items' );

if ( ! is_array( $pokrov_cons_items ) ) {
	$pokrov_cons_items = array();
}

if ( ! is_array( $pokrov_opp_items ) ) {
	$pokrov_opp_items = array();
}

$pokrov_banner_style = $pokrov_banner_url ? ' style="background-image: url(\'' . esc_url( $pokrov_banner_url ) . '\');"' : '';
?>
<?php if ( $pokrov_banner_bg || $pokrov_banner_title || $pokrov_banner_descr || $pokrov_banner_btn || $pokrov_label || $pokrov_title || $pokrov_descr || $pokrov_cons_title || ! empty( $pokrov_cons_items ) || $pokrov_opp_title || ! empty( $pokrov_opp_items ) ) : ?>
<section class="steps bankrot-steps sect-p bg--gray">
  <div class="container">

    <?php if ( $pokrov_banner_url || $pokrov_banner_title || $pokrov_banner_descr || $pokrov_banner_btn ) : ?>
      <div class="bankrot-steps-baner why-card d-none d-lg-flex"<?php echo $pokrov_banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
        <svg class="why-card-icon" style="fill: #fff;">
          <use xlink:href="<?php echo esc_url( $pokrov_icons . '#snow' ); ?>"></use>
        </svg>
        <?php if ( $pokrov_banner_title ) : ?>
          <div class="why-card-title text--white">
            <?php echo nl2br( esc_html( $pokrov_banner_title ) ); ?>
          </div>
        <?php endif; ?>
        <?php if ( $pokrov_banner_descr ) : ?>
          <div class="why-card-descr text--white mb-24">
            <?php echo nl2br( esc_html( $pokrov_banner_descr ) ); ?>
          </div>
        <?php endif; ?>
        <?php if ( $pokrov_banner_btn ) : ?>
          <button class="button button--black" data-fancybox data-src="#modalOrder">
            <?php echo esc_html( $pokrov_banner_btn ); ?>
            <svg>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
            </svg>
          </button>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="grid align-center">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name color-black--25">
            <?php echo esc_html( $pokrov_label ); ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="intro-title mb-30 mb-lg-24 fz-64">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
        <?php if ( $pokrov_descr ) : ?>
          <p class="fw-medium color-black--70 mb-35">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid">
      <div class="col-xl-6">
        <div class="p-32 p-lg-24 bg--white">
          <div class="d-flex mb-45 mb-lg-16 gap-20 gap-lg-12 align-center">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M25.3327 17.3307H6.66602V14.6641H25.3327V17.3307Z" fill="#DA1616" />
            </svg>
            <?php if ( $pokrov_cons_title ) : ?>
              <span class="fz-24 fw-medium color--red"><?php echo esc_html( $pokrov_cons_title ); ?></span>
            <?php endif; ?>
          </div>
          <?php if ( ! empty( $pokrov_cons_items ) ) : ?>
            <div class="color-black--70 d-flex flex-column gap-6 fw-medium">
              <?php foreach ( $pokrov_cons_items as $pokrov_item ) : ?>
                <?php $pokrov_item_text = isset( $pokrov_item['text'] ) ? $pokrov_item['text'] : ''; ?>
                <?php if ( $pokrov_item_text ) : ?>
                  <span><?php echo esc_html( $pokrov_item_text ); ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-xl-6">
        <div class="p-32 p-lg-24 bg--white">
          <div class="d-flex mb-45 mb-lg-16 gap-20 gap-lg-12 align-center">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M25.3327 17.3307H17.3327V25.3307H14.666V17.3307H6.66602V14.6641H14.666V6.66406H17.3327V14.6641H25.3327V17.3307Z"
                fill="#00817D" />
            </svg>
            <?php if ( $pokrov_opp_title ) : ?>
              <span class="fz-24 fw-medium color--green"><?php echo esc_html( $pokrov_opp_title ); ?></span>
            <?php endif; ?>
          </div>
          <?php if ( ! empty( $pokrov_opp_items ) ) : ?>
            <div class="d-flex flex-column gap-6 fw-medium">
              <?php foreach ( $pokrov_opp_items as $pokrov_item ) : ?>
                <?php $pokrov_item_text = isset( $pokrov_item['text'] ) ? $pokrov_item['text'] : ''; ?>
                <?php if ( $pokrov_item_text ) : ?>
                  <span><?php echo esc_html( $pokrov_item_text ); ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</section>
<?php endif; ?>
