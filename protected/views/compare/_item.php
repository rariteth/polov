<?php
/**
 * @var FController $this
 * @var Product $data
 */
use \argilla\collection\ui\BasketUI;
$parametersCompare = $widget->skin;
?>

<div class="compare-item">
  <div class="product">
    <?php if( $image = $data->getImage() ) { ?>
      <a class="product__image" href="<?php echo $data->getUrl()?>">
        <img data-src="<?php echo $image->pre?>"  src="/i/sp.gif" alt="<?php echo CHtml::encode($data->getHeader());?>"  class="js-lazy-pic" >
      </a>
    <?php }?>
    <div class="product__content">
      <div class="product__group">
        <a href="<?php echo $data->getUrl()?>"></a>
        <div class="product__name"><?php echo $data->getHeader();?></div>
      </div>
      <div class="product__price-line">
        <div class="product__price">
          <?php if( $data->isNotAvailable() ) {?>
            <div class="product__price-label">нет в наличии</div>
          <?php }?>
          <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>', 'Звоните')?>
        </div>

        <?php /* if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
      <?php echo $this->basket->ui->getRequestUI()->button($data, null, ['class' => 'product__buy-btn product__buy-btn--disabled'], [
        'name' => $data->getName(),
        'url' => $data->getUrl(),
        'img' => $data->image->pre
      ]) */ ?>
        <?php if ( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <?php echo $this->basket->ui->buttonAdd($data, ['Под заказ', 'В корзину'], ['class' => 'product__buy-btn product__buy-btn--order'], BasketUI::BT_GO_TO_COLLECTION);?>

        <?php } else if( $data->dump == ProductDump::AVAILABLE ) { ?>
          <?php echo $this->basket->ui->buttonAdd($data, null, ['class' => 'product__buy-btn'], BasketUI::BT_GO_TO_COLLECTION);?>
        <?php } ?>
      </div>
    </div>

    <?php echo $this->compare->ui->buttonRemove($data, '', ['class' => 'product__compare-link']);?>
  </div>

  <div class="compare-item__body">
    <?php foreach($parametersCompare as $parameterCompare) {?>
      <?php $productParameter = $data->getParameterById($parameterCompare->id)?>
      <div class="compare-item__param">
        <div class="compare-item__label"><?php echo $parameterCompare->name?></div>
        <div class="compare-item__value"><?php echo !empty($productParameter) ? $productParameter->value : '&mdash;'?></div>
      </div>
    <?php }?>
  </div>
</div>