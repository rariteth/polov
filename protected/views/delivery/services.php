<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @var DeliveryController $this
 * @var argilla\ext\delivery\domain\DeliveryService[] $deliveryServices
 */

?>
<div class="popup delivery-calc-popup" id="delivery-calc-popup">
  <span class="popup--close js-popup-close"></span>

  <div class="s19 bb uppercase m20">
             Стоимость доставки в <a href="#region-choice-popup" class="blue js-overlay"><?php echo Yii::app()->location->getName() ?></a>
  </div>

  <table class="delivery-calc-table m20">
    <?php foreach( $deliveryServices as $service  ) { ?>
      <tr>
        <td><img src="<?php echo $service->getLogo() ?>"></td>
        <td>
          <?php
          $tariff = $service->getTariffLowestPrice();
          $date = Yii::app()->format->ago($tariff->getMinDate()->format('Y-m-d 23:59:59'));
          $date = str_replace(' назад', '', $date);
          $price = $tariff->getMinCost();
          ?>
          <?php echo $date ?> <span class="s24 bb"> от <?php echo $price ?> руб.</span></td>
      </tr>
    <?php } ?>
  <div class="s12">
    <p class="m5">
             Точную стоимость доставки и сроки Вам сообщит наш менеджер в ближайшее время
                                                                                    </p>
    <p>
     Оплата доставки осуществляется во время получения товара от транспортной компании
                                                                              </p>
  </div>
</div>