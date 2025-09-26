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
      <a href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>">
        <img src="<?php echo $data->getImage()->pre;?>" alt="<?php echo CHtml::encode($data->name)?>">
      </a>
    <?php }?>
  </td>
  <td class="product__description">
    <div class="product__name">
      <a href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>">
        <?php echo $data->getHeader()?>
      </a>
    </div>
    <?php $this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="product__price product__price--for-item">
    <?php if ($data->getPriceOld()) { ?>
      <div class="old-price">
        <?php echo PriceHelper::price($data->getPriceOld(), ' руб.')?>
      </div>
    <?php } ?>
    <div class="price">
      <?php echo PriceHelper::price($data->getPrice(), ' руб.')?>
    </div>
  </td>
  <td class="product__amount">
    <div class="spinner js-spinner">
      <button class="spinner__control spinner__control--down js-spinner-down"></button>
      <?php echo $this->basket->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <button class="spinner__control spinner__control--up js-spinner-up"></button>
      <?php if( !empty($data->unit_in_pack) && $data->unit != $data->unit_in_pack  ) {?>
        <?php if( $data->getUnitAmount() !=  1 ) {?>
          <span class="spinner__units"><?php echo $data->getUnitAmount()*$data->collectionAmount;?> <?php echo ViewHelper::unit($data->unit_in_pack);?></span>
        <?php }?>
      <?php }?>
    </div>

    <?php if(  $data->unit != $data->unit_in_pack ) {?>
      <div class="unit-bottom"><?php echo ViewHelper::unit($data->unit);?></div>
    <?php }?>
  </td>
  <td class="product__price product__price--total">
    <div class="price">
      <?php echo PriceHelper::price($data->getPrice() * $data->collectionAmount, ' руб.')?>
    </div>
  </td>
  <td class="product__controls">
    <?php echo $this->basket->ui->buttonRemove($data, file_get_contents(dirname(__DIR__, 4) . '/i/remove-icon.svg'), array('class' => 'product__remove-button'))?>
  </td>
</tr>