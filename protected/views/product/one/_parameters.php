<?php
/**
 * @var Product $model
 * @var ProductParameterName[] $parameters
 * @var array $parametersNeedLink
 */
 ?>
<?php /* if( $parameters ) { ?>
  <?php $parts = Arr::divide($parameters, 2) ?>

  <div class="product-card--params mobile-spoiler js-mobile-spoiler">
    <div class="product-card--params-caption mobile-spoiler-header js-mobile-spoiler-anchor"><span>Характеристики</span></div>
    <div class="product-card--params-content mobile-spoiler-body js-mobile-spoiler-body">

      <?php foreach($parts as $part) {?>
        <?php if( $part ) { ?>
          <table class="product-card--params-list">
            <?php foreach($part as $parameter) { ?>
              <tr>
                <th><?php echo $parameter->name?>:</th>
                <td><?php echo $parameter->value?></td>
              </tr>
            <?php }?>
          </table>
        <?php } ?>
      <?php } ?>

    </div>
  </div>
<?php } */ ?>

<table class="product-card__params">
  <tr>
    <th><span>Способ укладки</span></th>
    <td>Механический замок</td>
  </tr>
  <tr>
    <th><span>Тип напольного покрытия</span></th>
    <td>SPC ламинат</td>
  </tr>
  <tr>
    <th><span>Материал</span></th>
    <td>ПВХ + карбонат кальция</td>
  </tr>
  <tr>
    <th><span>Основа</span></th>
    <td>Mineral Core (каменно-полимерный композит)</td>
  </tr>
  <tr>
    <th><span>Обработка поверхности</span></th>
    <td>Технология Easy Clean</td>
  </tr>
  <tr>
    <th><span>Защитный слой</span></th>
    <td>0,55 мм</td>
  </tr>
  <tr>
    <th><span>Поверхность</span></th>
    <td>Тиснение</td>
  </tr>
  <tr>
    <th><span>Тип рисунка</span></th>
    <td>Имитация фактуры дерева</td>
  </tr>
  <tr>
    <th><span>Размер</span></th>
    <td>83х1220 мм</td>
  </tr>
  <tr>
    <th><span>Толщина</span></th>
    <td>4 мм</td>
  </tr>
  <tr>
    <th><span>Размер упаковки</span></th>
    <td>2,2326 м2</td>
  </tr>
  <tr>
    <th><span>Размер</span></th>
    <td>83х1220 мм</td>
  </tr>
  <tr>
    <th><span>Толщина</span></th>
    <td>4 мм</td>
  </tr>
  <tr>
    <th><span>Размер упаковки</span></th>
    <td>2,2326 м2</td>
  </tr>
</table>
<button class="product-card__params-toggler js-toggle-all-params"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
