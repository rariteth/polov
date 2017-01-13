<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var AbstractCollectionCustomParameter[] $items
 */
?>
<tr class="order-table--product">
  <td>
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOldWithDiscount(), $data->getPriceWithDiscount()) ) { ?>
      <div class="text-left half-m">
        <div class="discount">
          <div class="discount-percent"><?php echo $economy?>%</div>
          <div class="economy">скидка<br /><?php echo PriceHelper::price($data->getPriceOldWithDiscount() - $data->getPriceWithDiscount(), ' руб.')?></div>
        </div>
        <div class="old-price">
          <?php echo PriceHelper::price($data->getPriceOldWithDiscount(), ' <span class="currency">руб.</span>')?>
        </div>
      </div>
    <?php } ?>

    <?php if( $data->image ) {?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $data->image->pre;?>" alt="<?php echo $data->getName() ?>">
      </a>
    <?php }?>

    <?php echo $this->basket->ui->buttonRemove($data, null, array('class' => 'btn remove-btn only-mobile'))?>
  </td>
  <td>
    <?php if( $data->articul ) {?>
      <div class="s12 m3">арт. <?php echo $data->articul;?></div>
    <?php } ?>
    <a href="<?php echo $data->getUrl()?>" class="product--name">
      <?php echo $data->getName()?>
    </a>
    <?php if( $items = $data->innerCollectionItems() ) {?>
      <?php foreach($items as $item) {?>
        <?php if( $item->isHidden() ) continue;?>
        <div class="s12 m3"><?php echo $item->getOrderItemName();?>: <?php echo $item->getOrderItemValue();?></div>
       <?php }?>
    <?php }?>
  </td>
  <td class="product--params">
    <?php //this->renderPartial('products/_product_parameters', $_data_);?>
  </td>
  <td class="price">
    <?php echo PriceHelper::price($data->getPriceWithDiscount(), ' <span class="currency">руб.</span>')?>
  </td>
  <td>
    <div class="s12 bb m5 amount-label">Количество:</div>
    <div class="spinner">
      <div class="spinner-down"></div>
      <?php echo $this->basket->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <div class="spinner-up"></div>
    </div>
  </td>
  <?php /*
    <td>
      <?php echo PriceHelper::price($data->getSum())?>
    </td>
  */ ?>
  <td class="not-mobile">
    <?php echo $this->basket->ui->buttonRemove($data, null, array('class' => 'btn remove-btn'))?>
  </td>
</tr>
<tr class="spacer"><td colspan="6"></td></tr>