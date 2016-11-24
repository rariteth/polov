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
 * @var argilla\ext\order\domains\Order $order
 */
?>
<?php if( $order->getProducts() ) { ?>
    <table class="products-table m10" style="border-spacing: 0; margin-bottom: 1em; table-layout: fixed;">
    <?php foreach($order->getProducts() as $key => $product) { ?>
      <tr class="product" style="background: white;">
        <td style="padding: 15px 5px;">
          <?php if( $product->getImage() ) {?>
            <a href="<?php echo $host.$product->getUrl()?>" target="_blank" style="color: black; text-decoration: none;">
              <img src="<?php echo $host.$product->getImage()?>" alt="" style="max-height: 100px; max-width: 130px;">
            </a>
          <?php } ?>
        </td>
        <td class="text-center" style="padding: 15px 5px; text-align: center;">
          <?php if ( $product->getArticul() ) { ?>
            <div class="s14 m3" style="font-size: 14px; line-height: 1.5; margin-bottom: 0.3em;">арт. <?php echo $product->getArticul()?></div>
          <?php } ?>
          <a href="<?php echo $host.$product->getUrl()?>" target="_blank" class="s15 uppercase bb" style="color: black; font-size: 15px; font-weight: bold; line-height: 1.5; text-decoration: none; text-transform: uppercase;"><?php echo $product->getName()?></a>
        </td>
        <td class="nowrap" style="padding: 15px 5px; white-space: nowrap;">
            <?php foreach($product->getItems() as $item) {?>
              <div class="s14" style="font-size: 14px; line-height: 1.5;"><?php echo $item->getName()?>: <?php echo $item->getValue()?></div>
          <?php }?>
          <?php if ( isset($product->count) ) {?>
            <div class="s14" style="font-size: 14px; line-height: 1.5;">
              кол-во: <?php echo $product->count?>
            </div>
          <?php }?>
        </td>
        <td class="nowrap" style="padding: 15px 5px; white-space: nowrap;">
          <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;"><?php echo PriceHelper::price($product->getSum())?> руб.</div>
        </td>
      </tr>
      <tr class="spacer"><td colspan="4" style="padding: 4px;"></td></tr>
    <?php }?>


    <?php /*if( isset($model->discount) && PriceHelper::isNotEmpty($model->discount) ) {?>
      <tr class="product total" style="background: white;">
        <td class="text-center" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;"></td>
        <td class="text-center" colspan="2" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;">
          <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
            Скидка:
          </div>
        </td>
        <td class="nowrap" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; white-space: nowrap;">
          <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
            <?php echo PriceHelper::price($model->discount)?>%
          </div>
        </td>
      </tr>
    <?php }*/?>
    <?php if( !$order->getDelivery()->isShow() ) {?>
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
    <tr class="product total" style="background: white;">
      <td class="text-center" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;"></td>
      <td class="text-center" colspan="2" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; text-align: center;">
        <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
          Итоговая стоимость:
        </div>
      </td>
      <td class="nowrap" style="padding: 15px 5px; padding-bottom: 4px; padding-top: 4px; white-space: nowrap;">
        <div class="s18 bb" style="font-size: 18px; font-weight: bold; line-height: 1.5;">
          <?php echo PriceHelper::price($order->getTotalSum(), ' руб.')?>
        </div>
      </td>
    </tr>
  </table>
<?php }?>