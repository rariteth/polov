<?php
/**
 * @var Order $data
 */
?>
<div class="order js-order">
  <div class="order--header js-toggle-order">
    Заказ №<?php echo $data->id?> от <?php echo date("d.m.Y", strtotime($data->date_create))?>, сумма <?php echo PriceHelper::price($data->sum, ' руб.');?>
  </div>
  <div class="order--body">
    <div class="inner">
      <div class="m3">Оплачен: Нет</div>
      <div class="m3">Доставка: (Самовывоз)</div>
      <?php if( PriceHelper::isNotEmpty($data->deliveryPrice) ) {?>
        <div class="m3">Стоимость доставки: <?php echo PriceHelper::price($data->deliveryPrice, ' руб.');?></div>
      <?php }?>
      <div class="m3">Способ оплаты: Наличные</div>
      <div class="m3">Статус: <?php echo $data->status?></div>
    </div>
    <table class="order--table">
      <?php foreach($data->products as $product) {?>
        <tr class="order--product">
          <td style="width: 20%">
            <a href=""><img src="/f/product/product-1.jpg" alt="" /></a>
          </td>
          <td style="width: 25%">
            <?php if( isset($product->history) ) {?>
              <div class="s12 m3">
                арт. <?php echo $product->history->articul?>
              </div>
            <?php } ?>
            <div class="bb nova uppercase">
              <a href=""><?php echo $product->name?></a>
            </div>
          </td>
          <td>
            Размер рамы: 24"
          </td>
          <td><div class="s12 m3">Количество:</div><?php echo $product->count?></td>
          <td><div class="price"><?php echo PriceHelper::price($product->sum, ' <span class="currency">руб.</span>')?></div></td>
        </tr>
      <?php }?>
    </table>
  </div>
</div>