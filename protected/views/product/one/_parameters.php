<?php
/**
 * @var Product $model
 * @var ProductParameterName[] $parameters
 */
 ?>

<div class="product-card--params mobile-spoiler js-mobile-spoiler">
  <div class="product-card--params-caption mobile-spoiler-header js-mobile-spoiler-anchor"><span>Характеристики</span></div>
  <div class="product-card--params-content mobile-spoiler-body js-mobile-spoiler-body">
    <?php /* if( $parameters ) { ?>
      <table class="product-card--params-list">
        <?php foreach($parameters as $parameter) { ?>
          <tr>
            <th><?php echo $parameter->name?></th>
            <td><?php echo $parameter->value?></td>
          </tr>
        <?php }?>
      </table>
    <?php } */ ?>

    <table class="product-card--params-list">
      <tr>
        <th>Артикул:</th>
        <td>SR90400</td>
      </tr>
      <tr>
        <th>Каталог:</th>
        <td>The Ceylon Collection</td>
      </tr>
      <tr>
        <th>Фабрика:</th>
        <td>WALLQUEST</td>
      </tr>
      <tr>
        <th>Длина:</th>
        <td>10</td>
      </tr>
      <tr>
        <th>Ширина:</th>
        <td>0.52</td>
      </tr>
      <tr>
        <th>Раппорт:</th>
        <td>0.53</td>
      </tr>
      <tr>
        <th>Материал:</th>
        <td>Бумага</td>
      </tr>
    </table>

    <table class="product-card--params-list">
      <tr>
        <th>Рисунок:</th>
        <td>Винтаж, Восточный рисунок, Вензель, Дамаск</td>
      </tr>
      <tr>
        <th>Вид обоев:</th>
        <td>Бумажные</td>
      </tr>
      <tr>
        <th>Покрытие:</th>
        <td>Акриловое</td>
      </tr>
      <tr>
        <th>Тип обоев:</th>
        <td>Рулонные</td>
      </tr>
      <tr>
        <th>Цвет:</th>
        <td>Бежевый, Сервый</td>
      </tr>
      <tr>
        <th>Помещение:</th>
        <td>Кабинет</td>
      </tr>
    </table>
  </div>
</div>
