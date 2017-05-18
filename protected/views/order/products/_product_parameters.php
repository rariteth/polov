<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var ProductParameterName $item
 */
?>
<table class="basket-product--params">
  <?php if( $data->getArticul() ) {?>
    <tr>
      <td colspan="2" class="basket-product--article"><?php echo $data->getArticul();?></td>
    </tr>
  <?php }?>
  <?php if( !empty($data->volume) ) {?>
    <tr>
      <td class="basket-product-param--label">Объем</td>
      <td class="basket-product-param--value"><?php echo $data->volume->name;?></td>
    </tr>
  <?php }?>
  <?php if( !empty($data->year) ) {?>
    <tr>
      <td class="basket-product-param--label">Винтаж</td>
      <td class="basket-product-param--value"><?php echo $data->year->name;?></td>
    </tr>
  <?php }?>
  <?php if( $items = $data->getCollectionItems() ) {?>
    <?php foreach($items as $item) {?>
      <tr>
        <td class="basket-product-param--label"><?php echo $item->parameterName->name?>:</td>
        <td class="basket-product-param--value"><?php echo $item->variant->name?></td>
      </tr>
    <?php }?>
  <?php }?>
</table>