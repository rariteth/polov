<?php
/**
 * @var UserProfileController $this
 * @var array $_data_
 *
 * @var OrderHistory $model
 * @var integer $count
 * @var \oboima\model\ChatMessage[] $chatMessages
 * @var string[] $predefinedMessagesList
 * @var string[] $receiversList
 */

$variants = array();
foreach ($model->products as $orderProduct)
{
  $variants[$orderProduct->groupId][$orderProduct->id] = $orderProduct;
}
?>

<script>
  document.order_guid = '35a74c7f-8ad1-11e5-970a-005056af0002';
</script>

<div class="profile-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="profile-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('ЗАКАЗ №' . $model->id . ' (от ' . date("d.m.Y", strtotime($model->date_create)) . ')')?></h1>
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
              <dd><?php echo $model->status->name ?></dd>
            </dl>
            <dl class="item">
              <dt>Статус оплаты:</dt>
              <dd><div style="color:red">ИНФЫ НЕТ</div></dd>
            </dl>
          </div>
          <div class="profile-page--order-header-group">
            <dl class="item">
              <dt>Адрес доставки:</dt>
              <dd><?php echo $model->address ?></dd>
            </dl>
            <dl class="item">
              <dt>Доп. инфо:</dt>
              <dd><?php echo $model->comment ?></dd>
            </dl>
            <?php /*
            <dl class="item">
              <dt>GUID:</dt>
              <dd><?php echo $model->external_id ?></dd>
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
                $history = $orderProduct->history;
                $product = $history->product;
                $sumAllWithDiscount += $orderProduct->sumWithDiscount;
                $sumAllWithoutDiscount += $orderProduct->sumWithoutDiscount;
                ?>
                <tr>
                  <td class="not-mobile"><?php echo ++$ctrProduct ?></td>
                  <td data-caption="Наименование">
                    <p>Артикул: <?php echo $history->articul ?></p>
                    <p>Каталог: <?php if ($product) echo $product->collection->name ?></p>
                    <p>Фабрика: <?php if ($product) echo $product->category->name ?></p>

                    <!--
                    <p>Артикул: 53132</p>
                    <p>Каталог: La Veneziana 2</p>
                    <p>Фабрика: MARBURG</p>
                    -->
                  </td>
                  <td class="pic-col">
                    <!--<img src="http://oboima.dev2.shogo.ru/f/product/pre_882cb62a4470de9dacd596e3ec833792.jpg" alt="" />-->
                    <img src="<?php echo $history->img?>" />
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
                <td class="order-history-table--left-border not-mobile" colspan="2"><?php echo PriceHelper::price(array_sum(Arr::getColumn($model->products, 'discount')), ' <span class="currency">₽</span>', '') ?></td>
                <td class="nowrap"><?php echo PriceHelper::price($sumAllWithDiscount, ' <span class="currency">₽</span>') ?></td>
                <td colspan="2" class="not-mobile"></td>
              </tr>
            </table>
          </div>
        <?php } ?>

        <?php if (OrderStatus::STATUS_WAIT_PAYMENT == $model->status->id) { ?>
        <div class="order-history-actions">
          <a class="item order-history-actions--pay" href="<?php echo $this->createUrl('order/paymentProcess', ['id' => $model->id]) ?>">Оплатить на сайте онлайн</a>
          <a class="item order-history-actions--invoice" href="<?php echo $this->createUrl('userProfile/historyInvoicePdf', ['id' => $model->id]) ?>">Счет на оплату</a>
        </div>
        <?php } ?>
      </div>
    </div>

    <?php // if (!empty($model->external_id)) $this->renderPartial('_chat', $_data_) ?>
  </div>
</div>

