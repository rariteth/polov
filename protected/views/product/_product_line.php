<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */
?>

<div class="product">
  <?php if( $image = $data->getImage() ) { ?>
    <a class="product__image" href="<?php echo $data->getUrl()?>">
      <img src="/f/product-<?php echo ($index % 4 + 1)?>.jpg" alt="">
      <?php /*<img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader());?>">*/?>
    </a>
  <?php }?>
  <div class="product__icons action-icons">
    <?php $this->renderPartial('/product/components/icons', ['data' => $data, 'index' => $index]);?>
  </div>
  <div class="product__content">
    <div class="product__name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
    </div>
    <?php if( $articul = $data->getArticul() ) {?>
      <div class="product__article">
        Артикул: <?php echo $articul?>
      </div>
    <?php }?>
    <table class="product__params">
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
        <td>0.55 мм</td>
      </tr>
    </table>
  </div>
  <div class="product__controls">
    <div class="product__actions">
      <?php echo $this->favorite->ui->buttonAdd($data, '<i class="icon">'.file_get_contents(dirname(__DIR__, 3) . '/i/favorite-icon-lines.svg').'</i>В избранное', array('class' => 'item item--favorite'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
      <?php echo $this->compare->ui->buttonAdd($data, '<i class="icon">'.file_get_contents(dirname(__DIR__, 3) . '/i/compare-icon-lines.svg').'</i>Сравнить', array('class' => 'item item--compare'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
    </div>
    <div class="product__price-container">
      <div class="product__price">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
          <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), ' руб.')?></div>
        <?php }?>
        <div class="price"><?php echo PriceHelper::price($data->getPrice(), ' руб.')?></div>
      </div>
      <div class="product__unit">
        /м&sup2;
      </div>
    </div>
    <?php echo $this->basket->ui->buttonAdd(
      $data,
      ['Купить', 'В корзину'],
      array(
        'class' => 'product__buy-button',
        'data-articul' => CHtml::encode($data->articul),
        'data-amount' => 1,
      ),
      \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
    );?>
  </div>
</div>