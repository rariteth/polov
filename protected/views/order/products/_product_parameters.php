<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var ProductParameterName $item
 */
?>
<table>
  <?php if( $items = $data->getCollectionItems() ) {?>
    <?php foreach($items as $item) {?>
      <tr>
        <td><?php echo $item->parameterName->name?>:</td>
        <td><?php echo $item->variant->name?></td>
      </tr>
    <?php }?>
  <?php }?>
</table>