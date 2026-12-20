<?php
/**
 * Main page: practice areas (ways) section.
 *
 * @package pokrov
 */

$pokrov_icons      = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label      = pokrov_post_meta( 'main_ways_label' );
$pokrov_descr      = pokrov_post_meta( 'main_ways_descr' );
$pokrov_btn_text   = pokrov_post_meta( 'main_ways_btn_text' );
$pokrov_btn_mobile = pokrov_post_meta( 'main_ways_btn_text_mobile' );
$pokrov_cards      = pokrov_post_meta( 'main_ways_cards' );

if ( ! is_array( $pokrov_cards ) ) {
	$pokrov_cards = array();
}
?>
<section class="ways bg--black sect-p relative z-1">
  <div class="container">
    <div class="grid ways-grid">
      <div class="col-xl-4">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name sect-name--gray"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-8">
        <?php if ( $pokrov_descr ) : ?>
          <div class="sectDescr text--white mb-35">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </div>
        <?php endif; ?>
        <?php if ( $pokrov_btn_text || $pokrov_btn_mobile ) : ?>
          <button class="button button--green">
            <span class="d-lg-none"><?php echo esc_html( $pokrov_btn_mobile ? $pokrov_btn_mobile : $pokrov_btn_text ); ?></span>
            <span class="d-none d-lg-block"><?php echo esc_html( $pokrov_btn_text ? $pokrov_btn_text : $pokrov_btn_mobile ); ?></span>
            <svg>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
            </svg>
          </button>
        <?php endif; ?>
      </div>
    </div>
    <?php if ( ! empty( $pokrov_cards ) ) : ?>
      <div class="grid sect-cards-mb">
        <div class="col-xl-4"></div>
        <?php
        foreach ( $pokrov_cards as $pokrov_card ) :
          $pokrov_card_title = isset( $pokrov_card['title'] ) ? $pokrov_card['title'] : '';
          $pokrov_card_descr = isset( $pokrov_card['descr'] ) ? $pokrov_card['descr'] : '';
          $pokrov_card_color = isset( $pokrov_card['bg_color'] ) ? $pokrov_card['bg_color'] : '';
          $pokrov_card_style = isset( $pokrov_card['text_style'] ) ? $pokrov_card['text_style'] : 'dark';
          $pokrov_card_btn   = isset( $pokrov_card['btn_text'] ) ? $pokrov_card['btn_text'] : '';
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
                <?php if ( $pokrov_card_btn ) : ?>
                  <button class="button button--black" data-fancybox data-src="#modalOrder">
                    <?php echo esc_html( $pokrov_card_btn ); ?>
                    <svg>
                      <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
                    </svg>
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
