<?php
/**
 * @var ProductController $this
 * @var Product[] $services
 */
 ?>
<?php if( !empty($services) ) {?>
  <section class="product-card--section services-section mobile-toggler js-mobile-toggler" id="services">
    <div class="wrapper">
      <div class="group level-1-paddings">
        <div class="product-card--services">
          <div class="h2 bb normal-m mobile-m0 mobile-toggler--caption">Услуги сборки и хранения</div>

            <div class="services-container mobile-toggler--body">
              <?php foreach($services as $service) {?>
                <div class="service">
                  <div class="inner">
                    <div class="service--caption">
                      <?php echo $service->name;?>
                    </div>
                    <div class="service--price">
                      <?php echo $service->notice;?> <span><?php echo PriceHelper::price($service->getPrice());?> руб.</span>
                    </div>
                    <?php echo $this->basket->buttonAdd($service, array('Купить', 'В корзине'), array('class' => 'btn'));?>
                  </div>
                </div>
              <?php }?>

              <div class="service-dummy"></div>
              <div class="service-dummy"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php }?>