<?php
/**
 * Global block: team.
 *
 * @package pokrov
 */

$pokrov_label   = pokrov_option( 'team_label' );
$pokrov_title   = pokrov_option( 'team_title' );
$pokrov_members = pokrov_option( 'team_members' );

if ( ! is_array( $pokrov_members ) ) {
	$pokrov_members = array();
}

// Декоративные пустые колонки сетки по позициям из макета.
$pokrov_spacers = array(
	0 => 2,
	2 => 1,
	5 => 1,
);
?>
<?php if ( $pokrov_label || $pokrov_title || ! empty( $pokrov_members ) ) : ?>
<section class="team team--pt sect-p">
  <div class="container">
    <?php if ( $pokrov_label || $pokrov_title ) : ?>
      <div class="grid align-end sectHead">
        <div class="col-lg-6">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-lg-6">
          <?php if ( $pokrov_title ) : ?>
            <h2 class="h2">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
    <?php if ( ! empty( $pokrov_members ) ) : ?>
      <div class="grid row-gap-70 row-gap-lg-20 column-gap-lg-12">
        <?php
        $pokrov_members_count = count( $pokrov_members );
        foreach ( array_values( $pokrov_members ) as $pokrov_member_index => $pokrov_member ) :
          $pokrov_member_image = isset( $pokrov_member['image'] ) ? (int) $pokrov_member['image'] : 0;
          $pokrov_member_name  = isset( $pokrov_member['name'] ) ? $pokrov_member['name'] : '';
          $pokrov_member_descr = isset( $pokrov_member['descr'] ) ? $pokrov_member['descr'] : '';
          ?>
          <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
            <div class="teamCard">
              <?php if ( $pokrov_member_image ) : ?>
                <div class="teamCardImage">
                  <?php echo pokrov_image( $pokrov_member_image, 'full', array( 'alt' => $pokrov_member_name ? $pokrov_member_name : 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
              <?php endif; ?>
              <?php if ( $pokrov_member_name ) : ?>
                <div class="teamCardTitle">
                  <?php echo esc_html( $pokrov_member_name ); ?>
                </div>
              <?php endif; ?>
              <?php if ( $pokrov_member_descr ) : ?>
                <div class="teamCardDescr">
                  <?php echo esc_html( $pokrov_member_descr ); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
          <?php
          if ( isset( $pokrov_spacers[ $pokrov_member_index ] ) && ( $pokrov_member_index + 1 ) < $pokrov_members_count ) :
            for ( $pokrov_i = 0; $pokrov_i < $pokrov_spacers[ $pokrov_member_index ]; $pokrov_i++ ) :
              ?>
              <div class="col-6 col-sm-4 col-xl-2 d-none d-xl-block"></div>
              <?php
            endfor;
          endif;
          ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
