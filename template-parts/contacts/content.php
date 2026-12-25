<?php
$blocks = carbon_get_the_post_meta('map_blocks');
?>
<section class="sect-p bg--gray sect-page contacts">
  <div class="container">
    <h1 class="articleTitle h1 fz-40 mb-30">
      Связаться с нами
    </h1>

    <?php foreach ($blocks as $item) :
      $rows = $item['rows'];
    ?>
      <div class="mapBlock mb-24 bg--white p-8">
        <div class="mapBlockContent p-24">
          <svg class="mb-95" style="fill: #060606; width: 32px; height: 32px;">
            <use xlink:href="<?= get_template_directory_uri() . '/assets/img/icons/icons.svg#snow' ?>"></use>
          </svg>
          <div class="mapBlockList">

            <?php foreach ($rows as $row) :
              $rows_type = $row['rows_type'];
              $rows_link = $row['rows_link'];
              $rows_text = $row['rows_text'];
            ?>
              <div class="mapBlockItem">
                <div class="fz-18 fz-lg-16 fw-medium color-black--50 mb-12 mb-lg-9">
                  <?php echo $row['rows_title']; ?>
                </div>
                <?php
                if ($rows_type == 'phone') {
                ?>
                  <a href="tel:<?= $rows_link; ?>" class="fz-24 fz-lg-22 fw-medium hover-green">
                    <?= $rows_text; ?>
                  </a>
                <?php
                } elseif ($rows_type == 'email') {
                ?>
                  <a href="mailto:mail@<?= $rows_link; ?>" class="fz-24 fz-lg-22 fw-medium hover-green">
                    <?= $rows_text; ?>
                  </a>
                <?php
                } else {
                ?>
                  <div class="fz-24 fz-lg-22 fw-medium">
                    <?php echo $row['rows_text']; ?>
                  </div>
                <?php
                }
                ?>

              </div>
            <?php endforeach; ?>

            <div class="mapBlockItem">
              <div class="fz-18 fz-lg-16 fw-medium color-black--50 mb-12 mb-lg-9">
                Как мы работаем
              </div>
              <div class="fz-24 fz-lg-22 fw-medium">
                <?php echo $item['time_days']; ?> <span style="color: #e9e9e9; margin-left: 4px; margin-right: 4px;">|</span> <?php echo $item['time_clock']; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="map">
          <iframe
            src="<?php echo $item['iframe']; ?>"
            width="560" height="400" frameborder="0" allowfullscreen="true" style="position:relative;"></iframe>
        </div>
      </div>
    <?php endforeach; ?>


    <div class="contactsReq">
      <div class="fz-24 fz-lg-22 fw-medium mb-35">
        <?php echo carbon_get_the_post_meta('cont_req_title'); ?>
      </div>
      <a href="<?php echo carbon_get_the_post_meta('cont_req_link'); ?>" class="fz-18 fz-lg-16 fw-medium hover-green" download>
        <?php echo carbon_get_the_post_meta('cont_req_text'); ?>
      </a>
    </div>

  </div>
</section>