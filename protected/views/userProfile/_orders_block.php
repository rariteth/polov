<?php
/**
 * @var \argilla\order\domains\Order $data
 */
?>

<tr>
  <td data-caption="Статус заказа"><?php echo $data->status->name ?></td>
  <td><a class="order-history-table--number" href="<?php echo Yii::app()->createUrl('userProfile/historyOne', ['id' => $data->id]) ?>">№<?php echo $data->number ?? $data->id ?></a></td>
  <td data-caption="Дата"><?php echo $data->createdAt->format("d.m.Y")?></td>
  <td data-caption="ФИО клиента"><?php echo $data->buyer->name ?></td>
  <td data-caption="Сумма" class="nowrap"><?php echo PriceHelper::price($data->sum, ' <span class="currency">₽</span>');?> </td>
  <td data-caption="Статус оплаты"><?php echo $data->status->name ?></td>
  <td data-caption="Менеджер по заказу"><?php echo \Arr::getValue($data, ['manager', 'profile', 'name'], '') ?> <?php echo \Arr::getValue($data, ['manager', 'profile', 'last_name'], '') ?></td>
</tr>


<?php /*
<tr class="spacer"><td colspan="4"></td></tr>
<tr class="order--separator"><td colspan="4"></td></tr>
<tr class="spacer"><td colspan="4"></td></tr>
<tr class="order--header js-order-header is-collapsed">
  <th><?php echo date("d.m.Y", strtotime($data->date_create))?></th>
  <th>№<?php echo $data->id?></th>
  <th class="price-label"><?php echo PriceHelper::price($data->sum, ' руб.');?>
    <?php if( $data->scoreSpent ) echo WineHelper::score($data->scoreSpent).' <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" data-ajax-params="" class="product-card--hint js-ajax-overlay"></a>';?>
  <th class="toggler-col"><span class="toggler js-toggle-history"><span class="collapsed-text">Подробнее</span><span class="expanded-text">Свернуть</span></span></th>
</tr>
<tr class="order--body">
  <td colspan="4">
    <table class="order">
      <tr class="order-body--header">
        <th></th>
        <th class="name-label">Название товара</th>
        <th class="not-small-mobile">Цена, руб.</th>
        <th><span class="not-small-mobile">Количество</span></th>
        <th>Стоимость, руб.</th>
      </tr>
      <?php foreach($data->products as $product) {?>
        <tr class="basket--product">
          <td class="basket-product--image">
            <img src="<?php echo $product->history->img;?>" alt="" />
          </td>
          <td class="product--description">
            <div class="basket-product--name">
              <?php echo $product->name?>
            </div>
            <div class="basket-product--article">
              <?php if( isset($product->history) ) echo $product->history->articul?>
            </div>
            <table class="basket-product--params">
              <tr>
                <td class="basket-product-param--label">Объем</td>
                <td class="basket-product-param--value">375 мл</td>
              </tr>
              <tr>
                <td class="basket-product-param--label">Винтаж</td>
                <td class="basket-product-param--value">2001</td>
              </tr>
            </table>
          </td>
          <td class="basket-product--price not-small-mobile">
            <?php echo PriceHelper::price($product->price, '')?>
          </td>
          <td class="basket-product--amount">
            <?php echo $product->count?>
            <span class="only-small-mobile">шт.</span>
          </td>
          <td class="basket-product--sum">
            <div class="relative">
              <?php echo PriceHelper::price($product->sum, '')?>
              <div class="basket-product--bonuses">
                +660 бонусов <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product-card--hint js-ajax-overlay"></a>
              </div>
            </div>
          </td>
        </tr>
      <?php } ?>
    </table>
  </td>
</tr>
*/?>