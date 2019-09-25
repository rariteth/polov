<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var array $_data_
 */
?>
<tr class="product">
  <td class="product__image">
    <?php if( $data->getImage() ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->getImage()->pre;?>" alt="<?php echo CHtml::encode($data->name)?>">
      </a>
    <?php }?>
  </td>
  <td class="product__description">
    <div class="product__name">
      <a href="<?php echo $data->getUrl()?>">
        <?php echo $data->getHeader()?>
      </a>
    </div>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="product__price">
    <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?>
  </td>
  <td class="product__amount">
    <div class="spinner js-spinner">
      <button class="spinner-down js-spinner-down">–</button>
      <?php echo $this->basket->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <button class="spinner-up js-spinner-up">+</button>
    </div>
  </td>
  <td class="product__price product__price--total">
    <?php echo PriceHelper::price($data->getPrice() * $data->collectionAmount, ' <span class="currency"><span>₽</span></span>')?>
  </td>
  <td class="product__controls">
    <?php echo $this->basket->ui->buttonRemove($data, 'Удалить', array('class' => 'product__remove-button'))?>
  </td>
</tr>
