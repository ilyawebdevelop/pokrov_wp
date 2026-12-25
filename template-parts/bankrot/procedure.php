<?php
/**
 * Bank page: procedure section.
 *
 * @package pokrov
 */

$pokrov_icons = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_image = (int) pokrov_post_meta( 'bank_proc_image' );
$pokrov_quote = pokrov_post_meta( 'bank_proc_quote' );
$pokrov_label = pokrov_post_meta( 'bank_proc_label' );
$pokrov_title = pokrov_post_meta( 'bank_proc_title' );
$pokrov_descr = pokrov_post_meta( 'bank_proc_descr' );
$pokrov_items = pokrov_post_meta( 'bank_proc_items' );

if ( ! is_array( $pokrov_items ) ) {
	$pokrov_items = array();
}
?>
<?php if ( $pokrov_image || $pokrov_quote || $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_items ) ) : ?>
<section class="steps procedure bg--black sect-p">
  <div class="container">
    <div class="grid align-center">
      <div class="col-xl-6">
        <?php if ( $pokrov_label ) : ?>
          <div class="sect-name text-2b"><?php echo esc_html( $pokrov_label ); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-xl-6">
        <?php if ( $pokrov_title ) : ?>
          <h2 class="intro-title text--white mb-35 fz-64">
            <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
          </h2>
        <?php endif; ?>
        <?php if ( $pokrov_descr ) : ?>
          <div class="fz-22 text--white">
            <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid mt-150">
      <div class="col-xl-6 steps-sticky">
        <div class="stepsImageWrap relative">
          <?php if ( $pokrov_image ) : ?>
            <?php echo pokrov_image( $pokrov_image, 'full', array( 'alt' => 'image', 'class' => 'stepsImage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          <?php endif; ?>
          <?php if ( $pokrov_quote ) : ?>
            <div class="stepsImageDescr">
              <?php echo nl2br( $pokrov_quote ) ; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-xl-6">
        <?php if ( ! empty( $pokrov_items ) ) : ?>
          <div class="stepsGrid">
            <?php foreach ( array_values( $pokrov_items ) as $pokrov_item_index => $pokrov_item ) : ?>
              <?php
              $pokrov_item_accent = isset( $pokrov_item['title_accent'] ) ? $pokrov_item['title_accent'] : '';
              $pokrov_item_title  = isset( $pokrov_item['title'] ) ? $pokrov_item['title'] : '';
              $pokrov_item_descr  = isset( $pokrov_item['descr'] ) ? $pokrov_item['descr'] : '';
              $pokrov_item_btn    = isset( $pokrov_item['btn_text'] ) ? $pokrov_item['btn_text'] : '';
              ?>
              <div class="stepsCard">
                <div class="stepsCardCount">
                  <?php echo esc_html( $pokrov_item_index + 1 ); ?>
                </div>
                <?php if ( $pokrov_item_accent || $pokrov_item_title ) : ?>
                  <div class="stepsCardTitle">
                    <?php if ( $pokrov_item_accent ) : ?>
                      <span><?php echo esc_html( $pokrov_item_accent ); ?></span>
                    <?php endif; ?>
                    <?php echo nl2br( esc_html( $pokrov_item_title ) ); ?>
                  </div>
                <?php endif; ?>
                <?php if ( $pokrov_item_descr ) : ?>
                  <div class="stepsCardDescr">
                    <?php echo nl2br( esc_html( $pokrov_item_descr ) ); ?>
                  </div>
                <?php endif; ?>
                <?php if ( $pokrov_item_btn ) : ?>
                  <button class="button button--black" data-fancybox data-src="#modalOrder">
                    <?php echo esc_html( $pokrov_item_btn ); ?>
                    <svg>
                      <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
                    </svg>
                  </button>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>
<?php endif; ?>
