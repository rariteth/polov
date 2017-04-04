<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>
<table class="basket--table">
  <tr>
    <th></th>
    <th class="basket-table--name-label">Наименование товара</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
    <th>Стоимость, руб.</th>
    <th></th>
  </tr>

  {items}

</table>

<?php /*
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
*/ ?>