<?php
/**
 * Order modal template.
 *
 * @package pokrov
 */

$pokrov_modal_title  = pokrov_option( 'modal_title' );
$pokrov_modal_descr  = pokrov_option( 'modal_descr' );
$pokrov_privacy_link = pokrov_option( 'footer_privacy_link' );
?>

<!-- modal -->
<!-- order -->
<div class="modal" id="modalOrder">

  <div class="mb-24">
    <?php if ( $pokrov_modal_title ) : ?>
      <h2 class="h2"><?php echo esc_html( $pokrov_modal_title ); ?></h2>
    <?php endif; ?>
    <button data-fancybox-close class="f-button is-close-btn" title="Close"><svg xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24" tabindex="-1">
        <path d="M20 20L4 4m16 0L4 20"></path>
      </svg>
    </button>
  </div>

  <div class="modalContent">
    <?php if ( $pokrov_modal_descr ) : ?>
      <p class="modalDescr mb-24">
        <?php echo esc_html( $pokrov_modal_descr ); ?>
      </p>
    <?php endif; ?>
    <div class="modalForm form">
      <div class="inputW mb-15">
        <input type="text" class="formInput" placeholder="Ваше имя">
      </div>
      <div class="inputW mb-15">
        <input type="tel" class="formInput" placeholder="Номер телефона*">
      </div>
      <div class="inputW mb-15">
        <input type="text" class="formInput" placeholder="Город">
      </div>
      <div class="inputW mb-15">
        <input type="text" class="formInput" placeholder="Тема обращения">
      </div>
      <div class="agreement mb-30">
        <input id="modalAgree" type="checkbox" hidden>
        <label for="modalAgree">
          <div class="rect"></div>
          <div class="agreementText">
            Отправляя форму, вы соглашаетесь на <a href="<?php echo esc_url( $pokrov_privacy_link ); ?>">обработку персональных данных</a> <a href="<?php echo esc_url( $pokrov_privacy_link ); ?>">и
              политикой конфиденциальности</a>
          </div>
        </label>
      </div>
      <button class="button button--green w-100 justify-between">
        Оставить заявку
        <svg>
          <use xlink:href="<?php echo esc_url( pokrov_asset( 'img/icons/icons.svg' ) . '#arrow-btn' ); ?>"></use>
        </svg>
      </button>
    </div>
  </div>
</div>
