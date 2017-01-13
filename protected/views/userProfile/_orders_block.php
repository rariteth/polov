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
      <?php if(isset($data->delivery->deliveryType->name)) { ?>
      <div class="m3">Доставка: (<?php echo $data->delivery->deliveryType->name ?>)</div>
      <?php } ?>
      <?php if( PriceHelper::isNotEmpty($data->deliveryPrice) ) {?>
        <div class="m3">Стоимость доставки: <?php echo PriceHelper::price($data->deliveryPrice, ' руб.');?></div>
      <?php }?>
      <?php if(isset($data->payment->paymentType->name)) { ?>
      <div class="m3">Способ оплаты: <?php echo $data->payment->paymentType->name ?></div>
      <?php } ?>
      <div class="m3">Статус: <?php echo $data->status?></div>
    </div>
    <table class="order--table">
      <?php foreach($data->products as $product) {?>
        <tr class="order--product">
          <td style="width: 20%">
            <?php if( isset($product->history) ) {?>
              <a href="<?php echo $product->history->url;?>"><img src="<?php echo $product->history->img;?>" alt="" /></a>
            <?php }?>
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
            <?php foreach($product->getItems(null, array('hiddenParameter')) as $item) {?>
              <?php echo $item->name;?>: <?php echo $item->value;?>
            <?php }?>
          </td>
          <td><div class="s12 m3">Количество:</div><?php echo $product->count?></td>
          <td><div class="price"><?php echo PriceHelper::price($product->sum, ' <span class="currency">руб.</span>')?></div></td>
        </tr>
      <?php }?>
    </table>
  </div>
</div>