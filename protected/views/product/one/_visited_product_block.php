<?php
/**
 * @var Product $data
 */

$dateAdd = Yii::app()->controller->getVisited()->getCollection()->getDateAdd($data);

?>
<a class="product" href="<?php echo $data->getUrl();?>">
  <?php if( $image = $data->getImage() ) {?>
    <div class="product--image">
      <img src="<?php echo $data->getImage();?>" alt="" />
    </div>
  <?php }?>
  <div class="product--date-seen"><?php echo date('d.m.Y', $dateAdd) ?></div>
  <div class="product--name">
    Арт. <?php echo $data->articul;?>
  </div>
</a>