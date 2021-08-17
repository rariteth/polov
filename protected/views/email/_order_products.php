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
 * @var \argilla\order\entity\Order $order
 */
Yii::import('frontend.models.order.delivery.OrderDeliveryType');
?>
<?php if( $order->getProducts() ) { ?>
  <table style="border-collapse: collapse; width: 100%; margin-bottom: 20px">
    <?php foreach( $order->getProducts() as $key => $product ) { ?>
      <?php if( Yii::app()->hasModule('gift') ) {?>
          <?php if( $product->getType() == \argilla\modules\gift\models\Gift::class ) continue;?>
      <?php }?>
      <tr>
        <td style="border-top: 1px solid #c4c4c4; border-bottom: 1px solid #c4c4c4; padding: 13px 25px 14px 0">
          <?php if( $product->getImage() ) {?>
            <a href="<?php echo $host.$product->getUrl()?>" target="_blank">
              <img src="<?php echo $host.$product->getImage()?>" alt="" width="105" />
            </a>
          <?php }?>
        </td>
        <td style="border-top: 1px solid #c4c4c4; border-bottom: 1px solid #c4c4c4; font-size: 14px; padding: 13px 25px 14px; vertical-align: top;">
          <a href="<?php echo $host.$product->getUrl()?>" target="_blank" style="color: #595959; text-decoration: none">
            <?php echo $product->getName()?>
          </a>
          <div style="padding-top: 15px; color: #888; font-size: 12px;">
            Артикул: <?php echo $product->getArticul()?>
          </div>
          <?php if( $parameters = $product->getItemsByTypes(['ProductOfferParam']) ) {?>
            <?php foreach($parameters as $parameter) {?>
              <div style="padding-top: 5px; color: #888; font-size: 12px;">
                <?php echo $parameter->getName() ?>: <?php echo $parameter->getValue() ?>
              </div>
            <?php }?>
          <?php } ?>
        </td>
        <?php /*
        <td style="border-top: 1px solid #c4c4c4; border-bottom: 1px solid #c4c4c4; padding: 40px 10px 30px; text-align: center; font-size: 17px; font-weight: bold; padding-bottom: 60px">
          <?php echo PriceHelper::price($product->getPrice())?>
        </td>
        */ ?>
        <td style="border-top: 1px solid #c4c4c4; border-bottom: 1px solid #c4c4c4; font-size: 12px; padding: 13px 25px 14px; color: #595959; width: 25%; vertical-align: top;">
          <?php echo $product->getCount()?>
        </td>
        <td style="border-top: 1px solid #c4c4c4; border-bottom: 1px solid #c4c4c4; font-size: 14px; padding: 13px 25px 14px; color: #595959; font-weight: bold; width: 25%; vertical-align: top;">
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
    <?php /* ?>
    <tr style="background: #d9dfe7;">
      <td></td>
      <td colspan="2" style="padding: 10px 0; font-size: 17px;">
        Доставка
      </td>
      <td colspan="2" style="text-align: right; padding: 10px 20px 10px 0; font-size: 17px;">
        <?php if( PriceHelper::isNotEmpty($order->deliveryPrice) || $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum())) {?>
          <?php if( $order->getDelivery()->deliveryType->isFreeDelivery($order->getSum()) ) {?>
            Бесплатно
          <?php } else {?>
            <?php echo PriceHelper::price($model->deliveryPrice, '')?>
          <?php }?>
        <?php } ?>
      </td>
    </tr>
    <?php */ ?>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 40px 25px 10px; font-size: 14px; font-weight: bold; color: #888">Количество товара</td>
      <td style="padding: 40px 25px 10px; font-size: 14px; color: #595959">
        <?php echo array_sum(array_map(function (\argilla\order\entity\Product $product) {
          return $product->getCount();
        }, $order->getProducts())) ?>
      </td>
    </tr>
    <?php /*
    <tr>
      <td></td>
      <td colspan="2" style="padding: 10px 25px; font-size: 14px; font-weight: bold; color: #888">Стоимость товаров</td>
      <td style="padding: 10px 25px; font-size: 14px; color: #595959">
        <?php echo PriceHelper::price($order->getSum(), ' руб.')?>
      </td>
    </tr>
      */
    ?>
    <?php if( $delivery = $order->getDelivery()->getPrice() ) {?>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 10px 25px; font-size: 14px; font-weight: bold; color: #888">Доставка</td>
      <td style="padding: 10px 25px; font-size: 14px; color: #595959">
        <?php echo PriceHelper::price($delivery, ' руб.');?>
      </td>
    </tr>
    <?php }?>
    <tr>
      <td colspan="4" style="padding-top: 5px; border-bottom: 1px dotted #c4c4c4">&nbsp;</td>
    </tr>
    <tr></tr>
    <?php if( $discount = $order->getDiscount() ) {?>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 30px 25px 10px; font-size: 14px; font-weight: bold; color: #888">Ваша скидка</td>
      <td style="padding: 30px 25px 10px; font-size: 14px; color: #595959">
        <?php echo PriceHelper::price($discount, ' руб.');?>
      </td>
    </tr>
    <?php }?>
    <?php if( $giftsCount = $order->getCustomField('giftsCount') ) {?>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 10px 25px; font-size: 14px; font-weight: bold; color: #888">Количество подарков</td>
      <td style="padding: 10px 25px; font-size: 14px; color: #595959">
        <?php echo $giftsCount;?>
      </td>
    </tr>
    <?php }?>
    <tr>
      <td></td>
      <td colspan="2" style="padding: 25px 25px 10px; font-size: 18px; font-weight: bold; color: #888">Итог:</td>
      <td style="padding: 25px 25px 10px; font-size: 18px; font-weight: bold; color: #595959">
        <?php echo PriceHelper::price($order->getTotalSum(), ' руб.')?>
      </td>
    </tr>
    <tr>
      <td colspan="4" style="padding-top: 25px; border-bottom: 1px dotted #c4c4c4">&nbsp;</td>
    </tr>
    <tr></tr>
  </table>
<?php }?>
