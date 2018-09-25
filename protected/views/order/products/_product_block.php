<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var array $_data_
 */
?>
<tr class="product">
  <td class="product--image">
    <?php if( $data->getImage() ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->getImage()->pre;?>" alt="<?php echo CHtml::encode($data->name)?>">
      </a>
    <?php }?>
  </td>
  <td class="product--description">
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>">
        <?php echo $data->getHeader()?>
      </a>
    </div>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="product--price">
    <div class="only-small-mobile product--mobile-label">
      Цена, <span class="currency">₽</span>
    </div>
    <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?>
  </td>
  <td class="product--amount">
    <div class="only-small-mobile product--mobile-label">
      Количество
    </div>
    <div class="spinner js-spinner">
      <button class="spinner-down js-spinner-down">–</button>
      <?php echo $this->basket->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <button class="spinner-up js-spinner-up">+</button>
      <div class="spinner-unit"><?php echo $data->size()->getUnit()?></div>
    </div>
  </td>
  <td class="product--price">
    <div class="only-small-mobile product--mobile-label">
      Стоимость, <span class="currency">₽</span>
    </div>
    <?php echo PriceHelper::price($data->getPrice() * $data->collectionAmount, ' <span class="currency"><span>₽</span></span>')?>
  </td>
  <td class="product--controls">
    <?php echo $this->basket->ui->buttonRemove($data, 'Удалить', array('class' => 'product--remove-button'))?>
  </td>
</tr>
