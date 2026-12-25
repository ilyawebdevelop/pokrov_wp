<?php
/**
 * About page: intro section.
 *
 * @package pokrov
 */

$pokrov_icons = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_bg_id = (int) pokrov_post_meta( 'about_intro_bg' );
$pokrov_label = pokrov_post_meta( 'about_intro_label' );
$pokrov_title = pokrov_post_meta( 'about_intro_title' );
$pokrov_descr = pokrov_post_meta( 'about_intro_descr' );
$pokrov_stats = pokrov_post_meta( 'about_intro_stats' );

if ( ! is_array( $pokrov_stats ) ) {
	$pokrov_stats = array();
}
?>
<?php if ( $pokrov_bg_id || $pokrov_label || $pokrov_title || $pokrov_descr || ! empty( $pokrov_stats ) ) : ?>
<section class="intro-about-sect">
  <div class="intro intro-about sect-p relative">
    <?php if ( $pokrov_bg_id ) : ?>
      <?php echo pokrov_image( $pokrov_bg_id, 'full', array( 'alt' => 'image', 'class' => 'sectImage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    <?php endif; ?>
  </div>

  <div class="about-stat bg--black relative">
    <div class="container">
      <?php if ( $pokrov_label || $pokrov_title || $pokrov_descr ) : ?>
        <div class="about-stat-grid grid align-center">
          <div class="col-xl-4">
            <?php if ( $pokrov_label ) : ?>
              <div class="sect-name sect-name--gray"><?php echo esc_html( $pokrov_label ); ?></div>
            <?php endif; ?>
          </div>
          <div class="col-xl-8">
            <?php if ( $pokrov_title ) : ?>
              <h1 class="h1 fz-72 text--white mb-30">
                <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
              </h1>
            <?php endif; ?>
            <?php if ( $pokrov_descr ) : ?>
              <div class="sectDescr text--white mb-95 mb-lg-24 fz-24">
                <?php echo nl2br( esc_html( $pokrov_descr ) ); ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if ( ! empty( $pokrov_stats ) ) : ?>
        <div class="grid relative about-stat-cards gap-lg-12">
          <div class="col-xl-4 d-none d-xl-block">

          </div>
          <?php
          foreach ( $pokrov_stats as $pokrov_stat ) :
            $pokrov_stat_value  = isset( $pokrov_stat['stat_value'] ) ? $pokrov_stat['stat_value'] : '';
            $pokrov_stat_accent = isset( $pokrov_stat['accent'] ) ? $pokrov_stat['accent'] : '';
            $pokrov_stat_descr  = isset( $pokrov_stat['descr'] ) ? $pokrov_stat['descr'] : '';
            $pokrov_stat_color  = isset( $pokrov_stat['bg_color'] ) ? $pokrov_stat['bg_color'] : '';
            $pokrov_stat_style  = isset( $pokrov_stat['text_style'] ) ? $pokrov_stat['text_style'] : 'dark';
            $pokrov_stat_white  = ( 'white' === $pokrov_stat_style );
            ?>
            <div class="col-md-6 col-xl-4">
              <div class="ways-card"<?php echo $pokrov_stat_color ? ' style="background-color: ' . esc_attr( $pokrov_stat_color ) . ';"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <svg class="ways-card-icon"<?php echo $pokrov_stat_white ? ' style="fill: #fff;"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                  <use xlink:href="<?php echo esc_url( $pokrov_icons . '#snow' ); ?>"></use>
                </svg>
                <div class="ways-card-content">
                  <?php if ( $pokrov_stat_value ) : ?>
                    <div class="mb-18 fz-92 fz-lg-64 fw-medium<?php echo $pokrov_stat_white ? ' text--white' : ''; ?>">
                      <?php echo esc_html( $pokrov_stat_value ); ?><?php if ( $pokrov_stat_accent ) : ?><span class="fz-32 fw-semibold"><?php echo esc_html( $pokrov_stat_accent ); ?></span><?php endif; ?>
                    </div>
                  <?php endif; ?>
                  <?php if ( $pokrov_stat_descr ) : ?>
                    <div class="fz-24 fw-medium about-stat-descr<?php echo $pokrov_stat_white ? ' text--white' : ''; ?>">
                      <?php echo nl2br( esc_html( $pokrov_stat_descr ) ); ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
