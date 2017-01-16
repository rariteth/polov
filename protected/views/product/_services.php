<?php
/**
 * @var ProductController $this
 * @var Product[] $services
 * @var bool $buyButton
 */
 ?>
<?php if( !empty($services) ) {?>
  <section class="product-card--section services-section mobile-toggler js-mobile-toggler" id="services">
    <div class="services-carousel-wrapper">
      <div class="product-card--services">
        <div class="h2 bb normal-m mobile-m0 mobile-toggler--caption">Услуги сборки и хранения</div>

          <div class="services-carousel js-services-carousel">
          <div class="services-container mobile-toggler--body js-tosrus-el">
            <?php for ($j = 2; $j > 0; $j--) { ?>
              <?php foreach($services as $service) {?>
                <div class="service">
                  <div class="inner">
                    <div class="service--caption">
                      <?php echo $service->name;?>
                    </div>
                    <div class="service--price">
                      <?php echo $service->notice;?> <span><?php echo PriceHelper::price($service->getPrice());?> руб.</span>
                    </div>
                    <?php if( isset($buyButton) && $buyButton ) { ?>
                      <?php echo $this->basket->ui->buttonAdd($service, array('Купить', 'В корзине'), array('class' => 'btn'));?>
                    <?php } else { ?>
                      <div class="text-center">
                        <a class="btn h33btn w142btn s20" href="<?php echo $service->getUrl();?>">Подробнее</a>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              <?php }?>
            <?php }?>

            <?php /* ?>
            <?php if( count($services) < 4 && count($services) > 6 ): ?>
              <div class="service-dummy"></div>
            <?php endif ?>
            <?php */ ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php }?>

