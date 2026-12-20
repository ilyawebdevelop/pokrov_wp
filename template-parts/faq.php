<?php
/**
 * Global block: FAQ.
 *
 * @package pokrov
 */

$pokrov_icons  = pokrov_asset( 'img/icons/icons.svg' );
$pokrov_label  = pokrov_option( 'faq_label' );
$pokrov_title  = pokrov_option( 'faq_title' );
$pokrov_image  = (int) pokrov_option( 'faq_image' );
$pokrov_name   = pokrov_option( 'faq_person_name' );
$pokrov_role   = pokrov_option( 'faq_person_role' );
$pokrov_quote  = pokrov_option( 'faq_person_quote' );
$pokrov_btn    = pokrov_option( 'faq_btn_text' );
$pokrov_items  = pokrov_option( 'faq_items' );

if ( ! is_array( $pokrov_items ) ) {
	$pokrov_items = array();
}
?>
<?php if ( $pokrov_label || $pokrov_title || $pokrov_btn || ! empty( $pokrov_items ) ) : ?>
<section class="faq sect-p bg-lg-gray">
  <div class="container">
    <div class="grid align-end">
      <div class="col-lg-6">
        <div class="d-none d-lg-block">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25 mb-60 mb-lg-24"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
          <?php if ( $pokrov_image ) : ?>
            <?php echo pokrov_image( $pokrov_image, 'full', array( 'alt' => 'image', 'class' => 'faqImage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          <?php endif; ?>
          <?php if ( $pokrov_name ) : ?>
            <div class="faqPersTitle">
              <?php echo esc_html( $pokrov_name ); ?>
            </div>
          <?php endif; ?>
          <?php if ( $pokrov_role ) : ?>
            <div class="faqPersWork">
              <?php echo esc_html( $pokrov_role ); ?>
            </div>
          <?php endif; ?>
          <?php if ( $pokrov_quote ) : ?>
            <div class="faqPersText">
              <?php echo nl2br( esc_html( $pokrov_quote ) ); ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if ( $pokrov_btn ) : ?>
          <a href="#" class="button button--green w-sm-100" data-fancybox data-src="#modalOrder">
            <?php echo esc_html( $pokrov_btn ); ?>
            <svg>
              <use xlink:href="<?php echo esc_url( $pokrov_icons . '#arrow-btn' ); ?>"></use>
            </svg>
          </a>
        <?php endif; ?>
      </div>
      <div class="col-lg-6">

        <div class="sectHead">
          <?php if ( $pokrov_label ) : ?>
            <div class="sect-name color-black--25 mb-24 d-block d-lg-none"><?php echo esc_html( $pokrov_label ); ?></div>
          <?php endif; ?>
          <?php if ( $pokrov_title ) : ?>
            <h2 class="h2">
              <?php echo nl2br( esc_html( $pokrov_title ) ); ?>
            </h2>
          <?php endif; ?>
        </div>
        <?php if ( ! empty( $pokrov_items ) ) : ?>
          <div class="accordionW">
            <?php foreach ( array_values( $pokrov_items ) as $pokrov_item_index => $pokrov_item ) : ?>
              <?php
              $pokrov_question = isset( $pokrov_item['question'] ) ? $pokrov_item['question'] : '';
              $pokrov_answer   = isset( $pokrov_item['answer'] ) ? $pokrov_item['answer'] : '';
              $pokrov_active   = ( 0 === $pokrov_item_index );
              ?>
              <div class="accordion-item">
                <div class="accordion-header<?php echo $pokrov_active ? ' active' : ''; ?>">
                  <?php echo esc_html( $pokrov_question ); ?>
                </div>
                <div class="accordion-content"<?php echo $pokrov_active ? ' style="display: block;"' : ''; ?>>
                  <?php echo nl2br( esc_html( $pokrov_answer ) ); ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
