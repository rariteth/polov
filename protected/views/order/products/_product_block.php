<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var array $_data_
 */
?>
<tr class="basket--product">
  <td class="basket-product--image">
    <?php if( $data->getImage() ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->getImage()->pre;?>" alt="<?php echo CHtml::encode($data->name)?>">
      </a>
    <?php }?>
  </td>
  <td class="basket-product--description">
    <a href="<?php echo $data->getUrl()?>" class="basket-product--name">
      <?php echo $data->name?>
    </a>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="basket-product--price">
    <div class="group">
      <?php if( $data->getPriceOld() > 0 ) {?>
        <div class="old-price" style="color: #979797 !important;"><?php echo PriceHelper::price($data->getPriceOld())?></div>
      <?php }?>
      <?php echo PriceHelper::price($data->getPriceWithDiscount())?>
    </div>
    <span class="s10 only-mobile">руб.</span>
  </td>
  <td class="basket-product--amount">
    <div class="spinner js-spinner">
      <span class="spinner--down js-spinner-down"></span>
      <?php echo $this->basket->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <span class="spinner--up js-spinner-up"></span>
      <span class="spinner--units">шт.</span>
    </div>
  </td>
  <td class="basket-product--sum">
    <div class="relative">
      <?php echo PriceHelper::price($data->getPriceWithDiscount() * $data->collectionAmount)?>
      <span class="s10 only-mobile">руб.</span>

      <?php if( $score = $data->getScore() ) {?>
        <div class="basket-product--bonuses">
          <?php echo WineHelper::score($score * $data->collectionAmount);?><a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product-card--hint js-ajax-overlay"></a>
        </div>
      <?php }?>

    </div>
  </td>
  <td class="basket-product--remove">
    <?php echo $this->basket->ui->buttonRemove($data, 'Удалить', array(
      'class' => 'btn js-ecommerce-remove',
      'data-ecommerce' => json_encode($this->eeCommerce->remove($data)),
    ))?>
  </td>
</tr>