<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<div class="h2 m15">Размер производителя для <?php echo $model->getHeader();?></div>
<?php if( $model->getRemainderList() && !$model->getRemainderList()->isEmpty() ) {?>
  <table class="size-table m25">
    <tbody>
    <tr>
      <td>Размер рамы универсальный</td>
      <?php foreach($model->getRemainderList()->getOffers() as $offer) {?>
        <td><?php echo $offer->getShortNamePart(1)?></td>
      <?php }?>
    </tr>
    <tr>
      <td>Рост, сантиметры</td>
      <?php foreach($model->getRemainderList()->getOffers() as $offer) {?>
        <td><?php echo $offer->getShortNamePart(2)?></td>
      <?php }?>
    </tr>
    <tr>
      <td>Размер рамы <?php ViewHelper::echoIfNotEmpty(isset($model->category), $model->category->name)?></td>
      <?php foreach($model->getRemainderList()->getOffers() as $offer) {?>
        <td><?php echo $offer->getShortNamePart(3)?></td>
      <?php }?>
    </tr>
    </tbody>
  </table>
<?php }?>
