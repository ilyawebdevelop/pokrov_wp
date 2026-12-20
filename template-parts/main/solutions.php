<?php
/**
 * Main page: solutions section.
 *
 * @package pokrov
 */

$pokrov_icons  = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_groups = pokrov_post_meta( 'main_solutions_groups' );

if ( ! is_array( $pokrov_groups ) ) {
	$pokrov_groups = array();
}
?>
<section class="solutions sect-p bg--gray">
  <div class="container">

    <?php foreach ( $pokrov_groups as $pokrov_group_index => $pokrov_group ) : ?>
      <?php
      $pokrov_group_title = isset( $pokrov_group['title'] ) ? $pokrov_group['title'] : '';
      $pokrov_group_cards = isset( $pokrov_group['cards'] ) && is_array( $pokrov_group['cards'] ) ? $pokrov_group['cards'] : array();
      ?>
      <?php if ( $pokrov_group_title ) : ?>
        <div class="sectHead">
          <h2 class="h2">
            <?php echo nl2br( esc_html( $pokrov_group_title ) ); ?>
          </h2>
        </div>
      <?php endif; ?>

      <?php if ( ! empty( $pokrov_group_cards ) ) : ?>
        <div class="grid<?php echo ( 0 === $pokrov_group_index ) ? ' mb-95' : ''; ?>">
          <?php foreach ( $pokrov_group_cards as $pokrov_card ) : ?>
            <?php
            $pokrov_card_title = isset( $pokrov_card['title'] ) ? $pokrov_card['title'] : '';
            $pokrov_card_descr = isset( $pokrov_card['descr'] ) ? $pokrov_card['descr'] : '';
            ?>
            <div class="col-xl-4">
              <div class="ways-card" style="background-color: #fff;">
                <svg class="ways-card-icon">
                  <use xlink:href="<?php echo esc_url( $pokrov_icons . '#snow' ); ?>"></use>
                </svg>
                <div class="ways-card-content">
                  <?php if ( $pokrov_card_title ) : ?>
                    <div class="ways-card-title">
                      <?php echo nl2br( esc_html( $pokrov_card_title ) ); ?>
                    </div>
                  <?php endif; ?>
                  <?php if ( $pokrov_card_descr ) : ?>
                    <div class="ways-card-descr color-black--70">
                      <?php echo nl2br( esc_html( $pokrov_card_descr ) ); ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>

  </div>
</section>
