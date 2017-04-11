<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 */
?>
<tr class="basket--product">
  <td class="basket-product--image">
    <?php if( $data->getImage() ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->getImage()->pre;?>" alt="<?php echo $data->name ?>">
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
    <?php echo PriceHelper::price($data->getPrice())?>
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
      <?php echo PriceHelper::price($data->getPrice())?>
      <span class="s10 only-mobile">руб.</span>
      <div class="basket-product--bonuses">
        +660 бонусов <a href="#" class="product-card--hint js-ajax-overlay"></a>
      </div>
    </div>
  </td>
  <td class="basket-product--remove">
    <?php echo $this->basket->ui->buttonRemove($data, 'Удалить', array('class' => 'btn'))?>
  </td>
</tr>
