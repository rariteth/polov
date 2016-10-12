<?php
/**
 * @var Product $data
 */
?>
<?php if( Yii::app()->user->isCallcenterOperator() ) { ?>
  <?php if( $reminderList = $data->getRemainderList() ) {?>
    <div class="callcenter-block">
      <div class="s19 bb half-m">Наличие товаров в магазинах</div>
      <table class="callcenter-table">
        <tr>
          <th></th>
          <?php foreach($reminderList->getOffers() as $offer) {?>
            <th><?php echo $offer->getShortName('', true);?></th>
          <?php }?>
        </tr>
        <?php foreach($reminderList->getWarehouses() as $warehouse) {?>
          <tr>
            <td><?php echo $warehouse->getName();?></td>
            <?php foreach($reminderList->getOffers() as $offer) {?>
              <th <?php echo ($reminderList->getAmount($warehouse, $offer) > 0) ? 'class="is-avail"' : '' ?>>
                <?php echo $reminderList->getAmount($warehouse, $offer)?>
              </th>
            <?php }?>
          </tr>
        <?php }?>
        <tr>
      </table>
    </div>
  <?php }?>
<?php }?>
