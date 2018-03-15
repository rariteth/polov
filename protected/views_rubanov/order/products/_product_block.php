<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 */
?>
<tr class="product">
  <td class="product--image">
    <?php if( $data->image ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->image->pre;?>" alt="<?php echo $data->name ?>">
      </a>
    <?php }?>
  </td>
  <td class="product--description">
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>">
        <?php echo $data->name?>
      </a>
    </div>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="product--price">
    <?php echo PriceHelper::price($data->getPrice())?>
  </td>
  <td class="product--amount">
    <div class="spinner js-spinner">
      <button class="spinner-down js-spinner-down">-</button>
      <?php echo $this->basket->inputAmountCollection($data, array('class' => 'inp')) ?>
      <button class="spinner-up js-spinner-up">+</button>
    </div>
  </td>
  <td class="product--price">
    <?php echo PriceHelper::price($data->getSum())?>
  </td>
  <td class="product--controls">
    <?php echo $this->basket->buttonRemove($data, 'Удалить', array('class' => 'product--remove-button'))?>
  </td>
</tr>
