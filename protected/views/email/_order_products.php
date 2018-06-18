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
  <table style="border-collapse: collapse; width: 100%; margin-bottom: 20px">
    <tr>
      <td colspan="2" style="border-bottom: 2px solid #e0e0e0; padding: 0 0 12px; font-size: 12px; color: #828282">Товар</td>
      <td style="border-bottom: 2px solid #e0e0e0; padding: 0 0 12px; color: #828282; font-size: 12px">Артикул</td>
      <td style="border-bottom: 2px solid #e0e0e0; padding: 0 0 12px; color: #828282; font-size: 12px">Количество</td>
      <td style="text-align: right; border-bottom: 2px solid #e0e0e0; padding: 0 20px 12px 0; color: #828282; font-size: 12px; text-align: right;">Цена, руб.</td>
    </tr>
    <?php foreach( $order->getProducts() as $key => $product ) { ?>
      <tr>
        <td style="border-bottom: 1px solid #e0e0e0; padding: 15px 20px 15px">
          <?php if( $product->getImage() ) {?>
            <a href="<?php echo $host.$product->getUrl()?>" target="_blank">
              <img src="<?php echo $host.$product->getImage()?>" alt="" width="115" />
            </a>
          <?php }?>
        </td>
        <td style="border-bottom: 1px solid #e0e0e0; font-size: 17px; padding: 15px 0;">
          <a href="<?php echo $host.$product->getUrl()?>" target="_blank" style="color: #000">
            <?php echo $product->getName()?>
          </a>
          <?php /*if( $parameters = $product->getItems('ProductParameter', array('ProductOption')) ) {?>
            <?php foreach($parameters as $parameter) {?>
              <div style="font-size: 16px"><?php echo $parameter->name?>: <?php echo $parameter->value?></div>
            <?php }?>
          <?php } */?>
        </td>
        <td style="border-bottom: 1px solid #e0e0e0; padding: 15px 0; font-size: 17px;">
          <?php echo $product->getArticul()?>
        </td>
        <?php /*
        <td style="border-bottom: 1px solid #e0e0e0; padding: 40px 10px 30px; text-align: center; font-size: 17px; font-weight: bold; padding-bottom: 60px">
          <?php echo PriceHelper::price($product->getPrice())?>
        </td>
        */ ?>
        <td style="border-bottom: 1px solid #e0e0e0; font-size: 17px; padding: 15px 0;">
          <?php echo $product->getCount()?>
        </td>
        <td style="border-bottom: 1px solid #e0e0e0; text-align: right; font-size: 17px; padding: 15px 20px 15px 0;">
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
    <tr style="background: #d9dfe7;">
      <td></td>
      <td colspan="2" style="padding: 10px 0; font-size: 17px;">
        Доставка
      </td>
      <td colspan="2" style="text-align: right; padding: 10px 20px 10px 0; font-size: 17px;">
        900

        <?php /*
        <?php if( PriceHelper::isNotEmpty($order->deliveryPrice) || $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum())) {?>
          <?php if( $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum()) ) {?>
            Бесплатно
          <?php } else {?>
            <?php echo PriceHelper::price($model->deliveryPrice, '')?>
          <?php }?>
        <?php } ?>
        */ ?>
      </td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 10px 0; font-size: 20px;">Стоимость выбранных товаров:</td>
      <td colspan="2" style="padding: 20px 20px 20px 0; text-align: right; font-size: 30px;">
        <?php echo PriceHelper::price($order->getTotalSum(), '')?>
      </td>
    </tr>
  </table>
<?php }?>
