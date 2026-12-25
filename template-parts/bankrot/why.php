<?php
/**
 * Bank page: what debts can be written off (why) section.
 *
 * @package pokrov
 */

$pokrov_icons     = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id     = (int) pokrov_post_meta( 'bank_why_bg' );
$pokrov_bg_url    = $pokrov_bg_id ? wp_get_attachment_image_url( $pokrov_bg_id, 'full' ) : '';
$pokrov_bg_sm_id  = (int) pokrov_post_meta( 'bank_why_bg_sm' );
$pokrov_label     = pokrov_post_meta( 'bank_why_label' );
$pokrov_title     = pokrov_post_meta( 'bank_why_title' );
$pokrov_descr     = pokrov_post_meta( 'bank_why_descr' );
$pokrov_cards     = pokrov_post_meta( 'bank_why_cards' );

if ( ! is_array( $pokrov_cards ) ) {
	$pokrov_cards = array();
}

$pokrov_style = $pokrov_bg_url ? ' style="background-image: url(\'' . esc_url( $pokrov_bg_url ) . '\');"' : '';
?>
<?php if ( $pokrov_bg_id || $pokrov_bg_sm_id || $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_cards ) ) : ?>
<section class="why bankrot-why sect-p"<?php echo $pokrov_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
  <div class="container">
    <div class="grid sect-cards-mb">
      <div class="col-xl-6"></div>
      <div class="col-xl-6">

        <div class="bankrot-why-content">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name text--white-25 mb-45 d-block d-xl-none"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>

          <?php if ( $pokrov_title ) : ?>
            <h2 class="intro-title mb-30 mb-lg-24">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
          <?php if ( $pokrov_descr ) : ?>
            <p class="fw-medium color-black--70 mb-35 mb-sm-0">
              <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
            </p>
          <?php endif; ?>
        </div>

      </div>
      <?php if ( $pokrov_bg_sm_id ) : ?>
        <?php echo pokrov_image( $pokrov_bg_sm_id, 'full', array( 'alt' => 'image', 'class' => 'sectImageSm d-block d-sm-none' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <?php endif; ?>
      <div class="col-12 col-md-6 col-xl-3"></div>
      <div class="col-12 col-md-6 col-xl-3"></div>
      <?php
      foreach ( $pokrov_cards as $pokrov_card ) :
        $pokrov_card_title = isset( $pokrov_card['title'] ) ? $pokrov_card['title'] : '';
        $pokrov_card_descr = isset( $pokrov_card['descr'] ) ? $pokrov_card['descr'] : '';
        $pokrov_card_color = isset( $pokrov_card['bg_color'] ) ? $pokrov_card['bg_color'] : '';
        $pokrov_card_style = isset( $pokrov_card['text_style'] ) ? $pokrov_card['text_style'] : 'dark';
        $pokrov_card_white = ( 'white' === $pokrov_card_style );
        ?>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="why-card"<?php echo $pokrov_card_color ? ' style="background-color: ' . esc_attr( $pokrov_card_color ) . ';"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
            <svg class="why-card-icon"<?php echo $pokrov_card_white ? ' style="fill: #fff;"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#snow' ); ?>"></use>
            </svg>
            <div class="why-card-content">
              <?php if ( $pokrov_card_title ) : ?>
                <div class="why-card-title<?php echo $pokrov_card_white ? ' text--white' : ''; ?>">
                  <?php echo nl2br(  $pokrov_card_title  ); ?>
                </div>
              <?php endif; ?>
              <?php if ( $pokrov_card_descr ) : ?>
                <div class="why-card-descr<?php echo $pokrov_card_white ? ' text--white' : ''; ?>">
                  <?php echo nl2br( esc_html( $pokrov_card_descr ) ); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>
<?php endif; ?>
