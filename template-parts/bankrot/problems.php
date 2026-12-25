<?php
/**
 * Bank page: problems section.
 *
 * @package pokrov
 */

$pokrov_icons  = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label  = pokrov_post_meta( 'bank_problems_label' );
$pokrov_title  = pokrov_post_meta( 'bank_problems_title' );
$pokrov_descr  = pokrov_post_meta( 'bank_problems_descr' );
$pokrov_cards  = pokrov_post_meta( 'bank_problems_cards' );

if ( ! is_array( $pokrov_cards ) ) {
	$pokrov_cards = array();
}
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_cards ) ) : ?>
<section class="ways bg--black sect-p relative z-1">
  <div class="container">
    <div class="grid sectHead align-center">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name text--white-25"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="h2 text--white mb-24">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
        <?php if ( $pokrov_descr ) : ?>
          <p class="text--white-70">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
    <?php if ( ! empty( $pokrov_cards ) ) : ?>
      <div class="grid sect-cards-mb">
        <?php
        foreach ( $pokrov_cards as $pokrov_card ) :
          $pokrov_card_title = isset( $pokrov_card['title'] ) ? $pokrov_card['title'] : '';
          $pokrov_card_descr = isset( $pokrov_card['descr'] ) ? $pokrov_card['descr'] : '';
          $pokrov_card_color = isset( $pokrov_card['bg_color'] ) ? $pokrov_card['bg_color'] : '';
          $pokrov_card_style = isset( $pokrov_card['text_style'] ) ? $pokrov_card['text_style'] : 'dark';
          $pokrov_card_white = ( 'white' === $pokrov_card_style );
          ?>
          <div class="col-xl-4">
            <div class="ways-card"<?php echo $pokrov_card_color ? ' style="background-color: ' . esc_attr( $pokrov_card_color ) . ';"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
              <svg class="ways-card-icon"<?php echo $pokrov_card_white ? ' style="fill: #fff;"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <use xlink:href="<?php echo esc_url( $pokrov_icons . '#snow' ); ?>"></use>
              </svg>
              <div class="ways-card-content">
                <?php if ( $pokrov_card_title ) : ?>
                  <div class="ways-card-title<?php echo $pokrov_card_white ? ' text--white' : ''; ?>">
                    <?php echo nl2br( esc_html( $pokrov_card_title ) ); ?>
                  </div>
                <?php endif; ?>
                <?php if ( $pokrov_card_descr ) : ?>
                  <div class="ways-card-descr<?php echo $pokrov_card_white ? ' text--white' : ''; ?>">
                    <?php echo nl2br( esc_html( $pokrov_card_descr ) ); ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
