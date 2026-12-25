<section class="sect-p bg--gray sect-page">
  <div class="container">
    <h1 class="h1 mb-30 mb-lg-24">
      Наши кейсы
    </h1>

    <?php
    $pokrov_icons         = pokrov_asset('img/icons/icons.svg');
    $pokrov_initial_count = (int) pokrov_post_meta('portfolio_initial_count', 6);
    $pokrov_initial_count = $pokrov_initial_count > 0 ? $pokrov_initial_count : 6;
    $pokrov_load_count    = (int) pokrov_post_meta('portfolio_load_count', 4);
    $pokrov_load_count    = $pokrov_load_count > 0 ? $pokrov_load_count : 4;

    $pokrov_query = new WP_Query(
      array(
        'post_type'      => 'portfolio',
        'posts_per_page' => -1,
        'orderby'        => array(
          'menu_order' => 'ASC',
          'date'       => 'DESC',
        ),
      )
    );

    $pokrov_index    = 0;
    $pokrov_has_more = $pokrov_query->post_count > $pokrov_initial_count;
    ?>
    <div class="grid gap-lg-12 js-portfolio-grid">

      <?php
      while ($pokrov_query->have_posts()) :
        $pokrov_query->the_post();
        $pokrov_post_id     = get_the_ID();
        $pokrov_num         = pokrov_post_meta('portfolio_num', '', $pokrov_post_id);
        $pokrov_situation   = pokrov_post_meta('portfolio_situation', '', $pokrov_post_id);
        $pokrov_what_done   = pokrov_post_meta('portfolio_what_done', '', $pokrov_post_id);
        $pokrov_result      = pokrov_post_meta('portfolio_result', '', $pokrov_post_id);
        $pokrov_doc_preview = (int) pokrov_post_meta('portfolio_doc_preview', 0, $pokrov_post_id);
        $pokrov_doc_full    = (int) pokrov_post_meta('portfolio_doc_full', 0, $pokrov_post_id);
        $pokrov_avatar      = (int) pokrov_post_meta('portfolio_avatar', 0, $pokrov_post_id);
        $pokrov_person_name = pokrov_post_meta('portfolio_person_name', '', $pokrov_post_id);
        $pokrov_person_role = pokrov_post_meta('portfolio_person_role', '', $pokrov_post_id);
        $pokrov_btn         = pokrov_post_meta('portfolio_btn_text', '', $pokrov_post_id);

        $pokrov_preview_url = $pokrov_doc_preview ? wp_get_attachment_image_url($pokrov_doc_preview, 'full') : '';
        $pokrov_full_url    = $pokrov_doc_full ? wp_get_attachment_image_url($pokrov_doc_full, 'full') : $pokrov_preview_url;
      ?>
        <div class="col-xl-6 portfolio-col<?php echo $pokrov_index >= $pokrov_initial_count ? ' d-none' : ''; ?>">
          <div class="portfolio-card">
            <?php if ($pokrov_num) : ?>
              <div class="portfolio-card-num">
                <?php echo esc_html($pokrov_num); ?>
              </div>
            <?php endif; ?>
            <div class="portfolio-card-title">
              <?php the_title(); ?>
            </div>
            <?php if ($pokrov_situation || $pokrov_what_done || $pokrov_result) : ?>
              <div class="portfolio-card-result">
                <?php if ($pokrov_situation) : ?>
                  <div class="portfolio-card-block">
                    <div class="portfolio-card-block-title">Ситуация</div>
                    <div class="content">
                      <p><?php echo nl2br(esc_html($pokrov_situation)); ?></p>
                    </div>
                  </div>
                <?php endif; ?>
                <?php if ($pokrov_what_done) : ?>
                  <div class="portfolio-card-block">
                    <div class="portfolio-card-block-title">Что сделали</div>
                    <div class="content">
                      <p><?php echo nl2br(esc_html($pokrov_what_done)); ?></p>
                    </div>
                  </div>
                <?php endif; ?>
                <?php if ($pokrov_result) : ?>
                  <div class="portfolio-card-block">
                    <div class="portfolio-card-block-title">Результат</div>
                    <div class="content">
                      <p><?php echo nl2br(esc_html($pokrov_result)); ?></p>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if ($pokrov_preview_url) : ?>
              <div class="portfolio-card-image-wrap">
                <a href="<?php echo esc_url($pokrov_full_url ? $pokrov_full_url : '#'); ?>" class="portfolio-card-image" data-fancybox="porfolio-gal">
                  <?php echo pokrov_image($pokrov_doc_preview, 'full', array('alt' => 'image', 'loading' => 'lazy')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                  ?>
                  <div class="eye">
                    <svg>
                      <use xlink:href="<?php echo esc_url($pokrov_icons . '#eye'); ?>"></use>
                    </svg>
                  </div>
                </a>
              </div>
            <?php endif; ?>
            <div class="portfolio-card-footer">
              <?php if ($pokrov_avatar || $pokrov_person_name || $pokrov_person_role) : ?>
                <div class="portfolio-card-person">
                  <?php if ($pokrov_avatar) : ?>
                    <?php echo pokrov_image($pokrov_avatar, 'full', array('alt' => 'avatar', 'class' => 'portfolio-card-avatar', 'loading' => 'lazy')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                    ?>
                  <?php endif; ?>
                  <div class="portfolio-card-person-content">
                    <?php if ($pokrov_person_name) : ?>
                      <div class="portfolio-card-person-title"><?php echo esc_html($pokrov_person_name); ?></div>
                    <?php endif; ?>
                    <?php if ($pokrov_person_role) : ?>
                      <div class="portfolio-card-person-text"><?php echo esc_html($pokrov_person_role); ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endif; ?>
              <?php if ($pokrov_btn) : ?>
                <button class="button button--green w-sm-100" data-fancybox data-src="#modalOrder">
                  <?php echo esc_html($pokrov_btn); ?>
                  <svg>
                    <use xlink:href="<?php echo esc_url($pokrov_icons . '#arrow-btn'); ?>"></use>
                  </svg>
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php $pokrov_index++; ?>
      <?php endwhile; ?>
      <?php wp_reset_postdata(); ?>

    </div>

    <?php if ($pokrov_has_more) : ?>
      <button class="button button--black loadMoreBtn mx-auto mt-45 fw-medium js-portfolio-more" type="button" data-load-count="<?php echo esc_attr($pokrov_load_count); ?>">
        Показать еще
        <svg>
          <use xlink:href="<?php echo esc_url($pokrov_icons . '#plus'); ?>"></use>
        </svg>
      </button>
    <?php endif; ?>

  </div>
</section>