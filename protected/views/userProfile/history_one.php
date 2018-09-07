<?php
/**
 * @var \UserProfileController $this
 * @var array $_data_
 *
 * @var \argilla\order\domains\Order $order
 * @var \oboima\model\OboimaInvoice|null $invoice
 * @var integer $count
 * @var \oboima\model\ChatMessage[] $chatMessages
 * @var string[] $predefinedMessagesList
 * @var string[] $receiversList
 * @var \User|null $mainManager
 * @var \User|null $secondManager
 * @var string $orderNumber
 */

$variants = array();
foreach ($order->products as $orderProduct)
{
  $variants[$orderProduct->groupId][$orderProduct->id] = $orderProduct;
}
?>

<script>
  document.order_guid = '<?php echo $order->getExternalId()?>';
</script>

<div class="profile-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="profile-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('ЗАКАЗ №' . $orderNumber . ' (от ' . date("d.m.Y", strtotime($order->date_create)) . ')')?></h1>
  </div>

  <div class="profile-page--container profile-page--container_with-chat">
    <div class="wrapper">
      <div class="profile-page--content">
        <?php if ($count > 1) { ?>
          <a class="profile-page--back-link" href="<?php echo $this->createUrl('userProfile/historyOrders') ?>">Все заказы (<?php echo $count ?>)</a>
        <?php } ?>

        <div class="profile-page--order-header">
          <div class="profile-page--order-header-group">
            <dl class="item">
              <dt>Статус заказа:</dt>
              <dd><?php echo $order->statusForUser ?></dd>
            </dl>
            <dl class="item">
              <dt>Статус оплаты:</dt>
              <dd><div style="color:red"><?php echo $order->paymentStatus;?></div></dd>
            </dl>
          </div>
          <div class="profile-page--order-header-group">
            <dl class="item">
              <dt>Адрес доставки:</dt>
              <dd><?php echo $order->delivery->getAddress() ?></dd>
            </dl>
            <dl class="item">
              <dt>Доп. инфо:</dt>
              <dd><?php echo $order->deliveryInfo ?></dd>
            </dl>
            <?php /*
            <dl class="item">
              <dt>GUID:</dt>
              <dd><?php echo $order->external_id ?></dd>
            </dl>
            */ ?>
          </div>
        </div>

        <?php $ctrVariant = 0 ?>
        <?php foreach ($variants as $variantProducts) {?>
          <div class="order-history-item">
            <div class="order-history-item--caption">Вариант <?php echo ++$ctrVariant ?></div>
            <table class="order-history-table order-history-table_lined">
              <tr>
                <th class="not-mobile">№</th>
                <th>Наименование</th>
                <th>Фото</th>
                <th>Кол-во</th>
                <th>Цена</th>
                <th>Сумма</th>
                <th>Скидка</th>
                <th>Цена со скидкой</th>
                <th>Сумма со скидкой</th>
                <th>Комментарий</th>
              </tr>

              <?php
              $ctrProduct = 0;
              $sumAllWithDiscount = 0;
              $sumAllWithoutDiscount = 0;
              foreach ($variantProducts as $orderProduct)
              {
                /** @var \argilla\order\domains\Product $orderProduct */
                //$history = $orderProduct->history;
                //$product = $history->product;
                $sumAllWithDiscount += $orderProduct->sumWithDiscount;
                $sumAllWithoutDiscount += $orderProduct->sumWithoutDiscount;
                ?>
                <tr>
                  <td class="not-mobile"><?php echo ++$ctrProduct ?></td>
                  <td data-caption="Наименование">
                    <p>Артикул: <?php echo $orderProduct->articul ?></p>
                    <?php if( $collection = $orderProduct->collection ) {?>
                      <p>Каталог: <?php echo $collection ?></p>
                    <?php }?>
                    <?php if( $category = $orderProduct->category ) {?>
                      <p>Фабрика: <?php echo $category?></p>
                    <?php }?>
                    <!--
                    <p>Артикул: 53132</p>
                    <p>Каталог: La Veneziana 2</p>
                    <p>Фабрика: MARBURG</p>
                    -->
                  </td>
                  <td class="pic-col">
                    <!--<img src="http://oboima.dev2.shogo.ru/f/product/pre_882cb62a4470de9dacd596e3ec833792.jpg" alt="" />-->
                    <img src="<?php echo $orderProduct->image?>" />
                  </td>
                  <td data-caption="Кол-во"><?php echo $orderProduct->count ?></td>
                  <td data-caption="Цена" class="nowrap"><?php echo PriceHelper::price($orderProduct->priceWithoutDiscount, ' <span class="currency">₽</span>') ?></td>
                  <td data-caption="Сумма" class="nowrap"><?php echo PriceHelper::price($orderProduct->sumWithoutDiscount, ' <span class="currency">₽</span>') ?></td>
                  <td data-caption="Скидка">
                    <?php if ($orderProduct->discountPercent > 0) { ?>
                      <p><?php echo $orderProduct->discountPercent ?></p>
                    <?php } ?>
                    <?php echo PriceHelper::price($orderProduct->discount, ' <span class="currency">₽</span>', '') ?>
                  </td>
                  <td data-caption="Цена со скидкой" class="nowrap"><?php echo PriceHelper::price($orderProduct->priceWithDiscount, ' <span class="currency">₽</span>') ?></td>
                  <td data-caption="Сумма со скидкой" class="nowrap"><?php echo PriceHelper::price($orderProduct->sumWithDiscount, ' <span class="currency">₽</span>') ?></td>
                  <td data-caption="Комментарий"><?php echo $orderProduct->comment ?></td>
                </tr>
              <?php } ?>
              <tr class="order-history-table--total-row">
                <td class="not-mobile"></td>
                <td colspan="3" class="not-mobile"></td>
                <td>Итого:</td>
                <td class="nowrap not-mobile"><?php echo PriceHelper::price($sumAllWithoutDiscount, ' <span class="currency">₽</span>') ?></td>
                <td class="order-history-table--left-border not-mobile" colspan="2"><?php echo PriceHelper::price(array_sum(Arr::getColumn($order->products, 'discount')), ' <span class="currency">₽</span>', '') ?></td>
                <td class="nowrap"><?php echo PriceHelper::price($sumAllWithDiscount, ' <span class="currency">₽</span>') ?></td>
                <td colspan="2" class="not-mobile"></td>
              </tr>
            </table>
          </div>
        <?php } ?>

        <?php if (OrderStatus::STATUS_WAIT_PAYMENT == $order->status->id) { ?>
        <div class="order-history-actions">
          <?php if ($invoice) {?>
            <?php // order/paymentProcess ?>
            <a class="item order-history-actions--pay" href="<?php echo $this->createUrl('userProfile/historyPayOnline', ['id' => $order->id]) ?>">Оплатить на сайте онлайн</a>
          <?php } ?>
          <a class="item order-history-actions--invoice" href="<?php echo $this->createUrl('userProfile/historyInvoicePdf', ['id' => $order->id]) ?>">Счет на оплату</a>
        </div>
        <?php } ?>
      </div>
    </div>

    <?php if (!empty($guid = $order->externalId)) $this->renderPartial('_chat', $_data_) ?>
  </div>
</div>

