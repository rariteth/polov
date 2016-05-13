<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>
<table class="order-table">
  {items}
</table>

<table>
  <tr>
    <td>
      Стоимость выбранных товаров:
    </td>
    <td>
      <?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?>
    </td>
  </tr>
</table>