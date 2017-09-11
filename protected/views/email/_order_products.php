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
Yii::import('frontend.share.helpers.VinoHelper');
Yii::import('frontend.share.helpers.WineHelper');
?>
<?php if( $order->getProducts() ) { ?>
  <div style="padding: 0 27px">
    <table class="products-table" style="border-spacing: 0; table-layout: fixed;">

      <?php if( $chargeOffScore = $order->getCustomField('chargeOffScore') ) {?>
        <tr>
          <th></th>
          <th style="padding: 0 0 20px 10px; font-weight: bold; font-size: 15px; color: #979797; text-align: left">
            <div style="margin-bottom: 5px">
              <img src="<?php echo $host?>/i/email/bonus-icon.png" alt="" />
            </div>
            <?php echo WineHelper::score($chargeOffScore, 'Было списано {score} {name}');?>
          </th>
          <th colspan="3"></th>
        </tr>
      <?php }?>

      <tr>
        <th style="padding: 7px 10px; font-size: 13px;"></th>
        <th style="padding: 7px 10px; font-size: 13px; font-weight: normal; text-align: left">Название товара</th>
        <th style="padding: 7px 10px; font-size: 13px; font-weight: normal; white-space: nowrap;">Цена, руб.</th>
        <th style="padding: 7px 10px; font-size: 13px; font-weight: normal;">Количество</th>
        <th style="padding: 7px 10px; font-size: 13px; font-weight: normal; white-space: nowrap;">Стоимость, руб.</th>
      </tr>
    <?php foreach($order->getProducts() as $key => $product) { ?>
      <tr class="product">
        <td style="padding: 10px 20px 15px 5px; border-top: 2px solid #eee; text-align: center;">
          <?php if( $product->getImage() ) {?>
            <a href="<?php echo $host.$product->getUrl()?>" target="_blank" style="color: black; text-decoration: none;">
              <img src="<?php echo $host.$product->getImage()?>" alt="" style="max-height: 100px; max-width: 72px;">
            </a>
          <?php } ?>
        </td>
        <td style="padding: 10px 5px 15px 10px; border-top: 2px solid #eee;">
          <a href="<?php echo $host.$product->getUrl()?>" target="_blank" style="color: #4f4f4f; font-size: 16px; font-weight: bold; line-height: 1.5; text-decoration: none;"><?php echo $product->getName()?></a>
          <?php if ( $product->getArticul() ) { ?>
            <div class="s14 m3" style="font-size: 14px; line-height: 1.5; margin-bottom: 0.3em;"><?php echo $product->getArticul()?></div>
          <?php } ?>
          <?php foreach($product->items()->getFilteredItems(['hiddenParameter'])as $item) {?>
            <div style="font-size: 14px; line-height: 1.5;"><?php echo $item->getName()?>: <span style="font-weight: bold"><?php echo $item->getValue()?></span></div>
          <?php }?>
        </td>
        <td class="nowrap" style="padding: 15px 5px; border-top: 2px solid #eee; white-space: nowrap; text-align: center;">
          <div style="font-size: 20px; font-weight: bold; line-height: 1.5;"><?php echo PriceHelper::price($product->getPrice())?> руб.</div>
        </td>
        <td style="border-top: 2px solid #eee; font-size: 18px; text-align: center;">
            <?php echo $product->getCount()?>
        </td>
        <td style="padding: 15px 5px; border-top: 2px solid #eee; white-space: nowrap; text-align: center">
          <div style="font-size: 20px; font-weight: bold; line-height: 1.5;"><?php echo PriceHelper::price($product->getSum())?> руб.</div>
          <?php /*if( $chargeOffScore = $order->getCustomField('chargeOffScore') ) {?>
            <?php echo WineHelper::score($chargeOffScore);?>
          <?php }*/?>
        </td>
      </tr>
    <?php }?>

    <?php if( $order->getDelivery()->isShow() ) {?>
      <tr class="product total" style="background: white;">
        <td class="text-center" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;"></td>
        <td class="text-center" colspan="2" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;">
          <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
          Доставка:
        </div>
        </td>
        <td class="nowrap" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; white-space: nowrap;">
          <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
            <?php if( $order->getDelivery()->isFree() ) {?>
              Бесплатно
            <?php } else {?>
              <?php echo PriceHelper::price($order->getDelivery()->getSum(), ' руб.')?>
            <?php }?>
          </div>
        </td>
      </tr>
    <?php }?>
    </table>
  </div>

  <div style="text-align: center; background: #e3d9c8; padding: 10px 0; font-size: 18px; line-height: 1.2">
    Итого: <span style="font-size: 32px; font-weight: bold; line-height: 1.2"><?php echo PriceHelper::price($order->getTotalSum(), ' руб.')?></span>
  </div>
<?php }?>