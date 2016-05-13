<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 */
?>
<tr class="order-table--product">
  <td>
    <?php if( $data->image ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->image->pre;?>" alt="<?php echo $data->name ?>">
      </a>
    <?php }?>
  </td>
  <td>
    <?php if( $data->articul ) {?>
      <div class="s12 m3">арт. <?php echo $data->articul;?></div>
    <?php } ?>
    <a href="<?php echo $data->getUrl()?>">
      <?php echo $data->name?>
    </a>
  </td>
  <td>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td>
    <?php echo PriceHelper::price($data->getPrice())?>
  </td>
  <td>
    <?php echo $this->basket->inputAmountCollection($data, array('class' => '')) ?>
  </td>
  <?php /*
    <td>
      <?php echo PriceHelper::price($data->getSum())?>
    </td>
  */ ?>
  <td>
    <?php echo $this->basket->buttonRemove($data, 'Удалить', array('class' => ''))?>
  </td>
</tr>
<tr class="spacer"><td colspan="6"></td></tr>