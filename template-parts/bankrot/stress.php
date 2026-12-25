<?php
/**
 * Bank page: why us (stress-free) section.
 *
 * @package pokrov
 */

$pokrov_icons    = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id    = (int) pokrov_post_meta( 'bank_stress_bg' );
$pokrov_bg_url   = $pokrov_bg_id ? wp_get_attachment_image_url( $pokrov_bg_id, 'full' ) : '';
$pokrov_bg_sm_id = (int) pokrov_post_meta( 'bank_stress_bg_sm' );
$pokrov_label    = pokrov_post_meta( 'bank_stress_label' );
$pokrov_title    = pokrov_post_meta( 'bank_stress_title' );
$pokrov_cards    = pokrov_post_meta( 'bank_stress_cards' );

if ( ! is_array( $pokrov_cards ) ) {
	$pokrov_cards = array();
}

$pokrov_style = $pokrov_bg_url ? ' style="background-image: url(\'' . esc_url( $pokrov_bg_url ) . '\');"' : '';
?>
<?php if ( $pokrov_bg_id || $pokrov_bg_sm_id || $pokrov_label || $pokrov_title || ! empty( $pokrov_cards ) ) : ?>
<section class="why sect-p"<?php echo $pokrov_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
  <?php if ( $pokrov_bg_sm_id ) : ?>
    <?php echo pokrov_image( $pokrov_bg_sm_id, 'full', array( 'alt' => '', 'class' => 'why-bgSm', 'aria-hidden' => 'true' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
  <div class="container">
    <div class="grid sect-cards-mb">
      <div class="col-xl-6"></div>
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name text--white-25 mb-45"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
        <?php if ( $pokrov_title ) : ?>
          <h2 class="intro-title text--white fz-64">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
      </div>
      <?php
      foreach ( $pokrov_cards as $pokrov_card_index => $pokrov_card ) :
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
                  <?php echo nl2br( esc_html( $pokrov_card_title ) ); ?>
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
        <?php
        // Декоративные пустые колонки сетки, как в макете (после второй карточки).
        if ( 1 === $pokrov_card_index && count( $pokrov_cards ) > 2 ) :
          for ( $pokrov_i = 0; $pokrov_i < 3; $pokrov_i++ ) :
            ?>
            <div class="col-12 col-md-6 col-xl-3"></div>
            <?php
          endfor;
        endif;
        ?>
      <?php endforeach; ?>

    </div>
  </div>
</section>
<?php endif; ?>
