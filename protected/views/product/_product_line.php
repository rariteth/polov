<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */

$inPack = floatval($data->value_in_pack);
$unitInPack = ViewHelper::unit($data->unit_in_pack);
$unit = ViewHelper::unit($data->unit);
$mainUnit = $unitInPack ? $unitInPack : $unit;
?>

<div class="product">
  <?php if( $image = $data->getImage() ) { ?>
    <a class="product__image" href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>">
      <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader());?>">
    </a>
  <?php }?>
  
  <?php if(empty($data->archive)){?>
    <div class="product__icons action-icons">
      <?php $this->renderPartial('/product/components/icons', ['data' => $data, 'limit' => 4]);?>
    </div>
  <?php }?>
  
  <div class="product__content">
    <div class="product__name">
      <a href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
    </div>
    <?php if( $articul = $data->getArticul() ) {?>
      <div class="product__article">
        Артикул: <?php echo $articul?>
      </div>
    <?php }?>
    <?php if( $parameters = $data->getParametersLine() ) {?>
    <table class="product__params">
      <?php foreach($parameters as $parameter) {?>
      <tr>
        <th><span><?php echo $parameter->name;?></span></th>
        <td><?php echo $parameter->value;?></td>
      </tr>
      <?php }?>
    </table>
    <?php }?>
  </div>
  <div class="product__controls">
    <?php if(empty($data->archive)){?>
  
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
          / <?php echo $data->unit_in_pack ? ViewHelper::unit($data->unit_in_pack) : ViewHelper::unit($data->unit);?>
        </div>
      </div>
      <?php echo $this->basket->ui->buttonAdd(
        $data,
        ['Купить', 'В корзину'],
        array(
          'class' => 'product__buy-button',
          'data-articul' => CHtml::encode($data->articul),
        ),
        \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
      );?>
    
      <?php if( $unit != $mainUnit ) {?>
        <div class="product__item-price">&nbsp;&nbsp;
          <span class="nowrap">
             <?php echo PriceHelper::price($data->getPrice() * $inPack , ' руб.');?>/<?php echo $unit;?> - <?php echo $inPack?> <?php echo $mainUnit?>
          </span>
        </div>
      <?php }?>
      
   <?php }else{?>
      <div class="product-price-caption m50">В архиве</div>
      <a class="product__buy-button" href="<?php echo $this->curcity['url']?><?php  echo $data->getUrl() ?>">Подробнее</a>
    <?php }?>
  </div>
</div>
