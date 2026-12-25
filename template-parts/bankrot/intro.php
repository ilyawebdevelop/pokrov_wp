<?php
/**
 * Bank page: intro section.
 *
 * @package pokrov
 */

$pokrov_icons      = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id      = (int) pokrov_post_meta( 'bank_intro_bg' );
$pokrov_bg_sm_id   = (int) pokrov_post_meta( 'bank_intro_bg_sm' );
$pokrov_title      = pokrov_post_meta( 'bank_intro_title' );
$pokrov_advantages = pokrov_post_meta( 'bank_intro_advantages' );
$pokrov_descr      = pokrov_post_meta( 'bank_intro_descr' );
$pokrov_btn_text   = pokrov_post_meta( 'bank_intro_btn_text' );

if ( ! is_array( $pokrov_advantages ) ) {
	$pokrov_advantages = array();
}
?>
<?php if ( $pokrov_bg_id || $pokrov_bg_sm_id || $pokrov_title || ! empty( $pokrov_advantages ) || $pokrov_descr || $pokrov_btn_text ) : ?>
<section class="intro intro-bankrot sect-p">
  <?php if ( $pokrov_bg_id ) : ?>
    <?php echo pokrov_image( $pokrov_bg_id, 'full', array( 'alt' => 'image', 'class' => 'sectImage d-none d-sm-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>

  <div class="container relative">

    <?php if ( $pokrov_title ) : ?>
      <h1 class="intro-title">
        <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
      </h1>
    <?php endif; ?>

    <?php if ( ! empty( $pokrov_advantages ) ) : ?>
      <div class="introAdv mb-220 d-none d-lg-block">
        <ul>
          <?php foreach ( $pokrov_advantages as $pokrov_advantage ) : ?>
            <?php $pokrov_advantage_text = isset( $pokrov_advantage['text'] ) ? $pokrov_advantage['text'] : ''; ?>
            <?php if ( $pokrov_advantage_text ) : ?>
              <li>
                <?php echo esc_html( $pokrov_advantage_text ); ?>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ( $pokrov_descr ) : ?>
      <div class="intro-bankrot-descr fw-medium fz-22">
        <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
      </div>
    <?php endif; ?>

    <?php if ( $pokrov_btn_text ) : ?>
      <button class="button button--green w-sm-100 justify-between" data-fancybox data-src="#modalOrder">
        <?php echo esc_html( $pokrov_btn_text ); ?>
        <svg>
          <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
        </svg>
      </button>
    <?php endif; ?>

  </div>
  <?php if ( $pokrov_bg_sm_id ) : ?>
    <?php echo pokrov_image( $pokrov_bg_sm_id, 'full', array( 'alt' => 'image', 'class' => 'sectImageSm d-block d-sm-none' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <?php endif; ?>
</section>
<?php endif; ?>
