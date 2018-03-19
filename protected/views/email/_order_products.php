<?php
/**
 * @var CController $this
 *
 * @var string $subject
 * @var string $host
 * @var string $project
 * @var string $content
 * @var ContactField[] $emails
 * @var ContactField $email
 * @var ContactField[] $phones
 * @var ContactField $phone
 *
 * @var argilla\order\domains\Order $order
 */
Yii::import('frontend.models.order.delivery.OrderDeliveryType');
?>
<?php if( $order->getProducts() ) { ?>
  <table cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td style="padding:30px 60px">
        <table style="border-collapse: collapse; width: 100%; margin-bottom: 20px">
          <tr>
            <td colspan="2" style="border-bottom: 1px solid #939393; padding: 0 0 12px; font-size: 24px; font-weight: bold; color: #000">вы заказали</td>
            <td style="text-align: center; border-bottom: 1px solid #939393; padding: 0 0 12px; color: #939393; font-size: 12px">Цена<br> руб</td>
            <td style="text-align: center; border-bottom: 1px solid #939393; padding: 0 0 12px; color: #939393; font-size: 12px">Количество<br> шт</td>
            <td style="text-align: center; border-bottom: 1px solid #939393; padding: 0 0 12px; color: #939393; font-size: 12px">Стоимость<br> руб</td>
          </tr>
          <?php foreach( $order->getProducts() as $key => $product ) { ?>
            <tr>
              <td style="border-bottom: 1px solid #939393; padding: 40px 0 30px">
                <?php if( $product->getImage() ) {?>
                  <a href="<?php echo $host.$product->getUrl()?>" target="_blank">
                    <img src="<?php echo $host.$product->getImage()?>" alt="" width="150" />
                  </a>
                <?php }?>
              </td>
              <td style="border-bottom: 1px solid #939393; padding: 40px 0 30px">
                <div style="font-size: 14px; font-weight: bold; padding-bottom: 10px"><?php echo $product->getName()?></div>
                <div style="color: #939393; padding-bottom: 10px">
                  Код товара: <?php echo $product->getArticul()?>
                </div>
                <?php /*if( $parameters = $product->getItems('ProductParameter', array('ProductOption')) ) {?>
                  <?php foreach($parameters as $parameter) {?>
                    <div style="font-size: 16px"><?php echo $parameter->name?>: <?php echo $parameter->value?></div>
                  <?php }?>
                <?php } */?>
              </td>
              <td style="border-bottom: 1px solid #939393; padding: 40px 10px 30px; text-align: center; font-size: 14px; font-weight: bold; padding-bottom: 60px">
                <?php echo PriceHelper::price($product->getPrice())?>
              </td>
              <td style="border-bottom: 1px solid #939393; padding: 40px 10px 30px; text-align: center; font-size: 14px; font-weight: bold; padding-bottom: 60px">
                <?php echo $product->getCount()?>
              </td>
              <td style="border-bottom: 1px solid #939393; padding: 40px 10px 30px; text-align: center; font-size: 14px; font-weight: bold; padding-bottom: 60px">
                <?php echo PriceHelper::price($product->getSum())?>
              </td>
            </tr>
          <?php }?>
          <?php /* if( $options = $product->getItems('ProductOption') ) {?>
            <?php foreach($options as $option) {?>
              <tr>
                <td></td>
                <td style="background: #f2f2f2; border: 1px solid #e5e5e5">
                  <?php echo $option->value?>
                </td>
                <td style="background: #f2f2f2; border: 1px solid #e5e5e5; text-align: center">
                </td>
                <td style="background: #f2f2f2; border: 1px solid #e5e5e5; text-align: center">
                  <?php echo $option->amount?>
                </td>
                <td style="background: #f2f2f2; border: 1px solid #e5e5e5; text-align: center">
                  <span style="font-size: 22px; font-weight: bold"><?php echo PriceHelper::price($option->price * $option->amount)?></span>
                </td>
              </tr>
            <?php }?>
          <?php } */?>
          <?php /* if( isset($model->discount) && PriceHelper::isNotEmpty($model->discount) ) {?>
            <tr>
              <td colspan="3" style="text-align: right; padding-right: 20px; font-size: 16px">
                Скидка:
              </td>
              <td style="text-align: center; font-size: 22px; font-weight: bold">
                <?php echo PriceHelper::price($model->discount)?>%
              </td>
            </tr>
          <?php } */?>
          <tr>
            <td colspan="5">
              <table style="border-collapse: collapse; width: 100%; margin-bottom: 20px">
                <tr>
                  <td style="padding-top: 35px; width: 50%">
                    <?php /* ?>
                    <a href="" target="_blank">
                      <img src="<?php echo $host?>/i/email/track-button.png" alt="Отслеживать заказ" />
                    </a>
                    <?php */ ?>
                  </td>
                  <td style="padding-top: 25px; text-align: right; font-size: 24px; font-weight: bold; color: #939393; white-space: nowrap">
                    <?php /*if( PriceHelper::isNotEmpty($order->deliveryPrice) || $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum())) {?>
                      <div style="font-size: 14px; padding-bottom: 10px">доставка</div>
                      <?php if( $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum()) ) {?>
                        Бесплатно
                      <?php } else {?>
                        <?php //echo PriceHelper::price($model->deliveryPrice, ' руб')?>
                      <?php }?>
                    <?php } */ ?>
                  </td>
                  <td style="padding-top: 25px; padding-left: 80px; text-align: right; font-size: 24px; font-weight: bold; color: #000; white-space: nowrap">
                    <div style="font-size: 14px; padding-bottom: 10px">итого</div>
                    <?php echo PriceHelper::price($order->getTotalSum(), ' руб')?>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
<?php }?>
