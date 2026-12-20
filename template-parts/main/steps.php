<?php
/**
 * Main page: steps section.
 *
 * @package pokrov
 */

$pokrov_icons        = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_image_id     = (int) pokrov_post_meta( 'main_steps_image' );
$pokrov_label        = pokrov_post_meta( 'main_steps_label' );
$pokrov_title        = pokrov_post_meta( 'main_steps_title' );
$pokrov_descr        = pokrov_post_meta( 'main_steps_descr' );
$pokrov_quote        = pokrov_post_meta( 'main_steps_quote' );
$pokrov_items        = pokrov_post_meta( 'main_steps_items' );
$pokrov_about_label  = pokrov_post_meta( 'main_steps_about_label' );
$pokrov_about_descr  = pokrov_post_meta( 'main_steps_about_descr' );
$pokrov_about_btn    = pokrov_post_meta( 'main_steps_about_btn_text' );
$pokrov_about_link   = pokrov_post_meta( 'main_steps_about_btn_link' );

if ( ! is_array( $pokrov_items ) ) {
	$pokrov_items = array();
}
?>
<section class="steps bg--black sect-p pb-0">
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
          <?php if ( $pokrov_image_id ) : ?>
            <?php echo pokrov_image( $pokrov_image_id, 'full', array( 'alt' => 'image', 'class' => 'stepsImage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          <?php endif; ?>
          <?php if ( $pokrov_quote ) : ?>
            <div class="stepsImageDescr">
              <?php echo nl2br( esc_html( $pokrov_quote ) ); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-xl-6">
        <?php if ( ! empty( $pokrov_items ) ) : ?>
          <div class="stepsGrid">
            <?php
            foreach ( $pokrov_items as $pokrov_item_index => $pokrov_item ) :
              $pokrov_item_title = isset( $pokrov_item['title'] ) ? $pokrov_item['title'] : '';
              $pokrov_item_descr = isset( $pokrov_item['descr'] ) ? $pokrov_item['descr'] : '';
              $pokrov_item_btn   = isset( $pokrov_item['btn_text'] ) ? $pokrov_item['btn_text'] : '';
              ?>
              <div class="stepsCard">
                <div class="stepsCardCount">
                  <?php echo esc_html( $pokrov_item_index + 1 ); ?>
                </div>
                <?php if ( $pokrov_item_title ) : ?>
                  <div class="stepsCardTitle">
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

    <?php if ( $pokrov_about_label || $pokrov_about_descr || $pokrov_about_btn ) : ?>
      <div class="grid sect-p">
        <div class="col-xl-6">
          <?php if ( $pokrov_about_label ) : ?>
            <div class="sect-name text-2b"><?php echo esc_html( $pokrov_about_label ); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-xl-6">
          <?php if ( $pokrov_about_descr ) : ?>
            <div class="fz-24 fw-medium text--white-50 mb-35">
              <?php echo nl2br( esc_html( $pokrov_about_descr ) ); ?>
            </div>
          <?php endif; ?>
          <?php if ( $pokrov_about_btn ) : ?>
            <a href="<?php echo esc_url( $pokrov_about_link ? $pokrov_about_link : '#' ); ?>" class="button button--green w-sm-100 justify-between">
              <?php echo esc_html( $pokrov_about_btn ); ?>
              <svg>
                <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
              </svg>
            </a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>
