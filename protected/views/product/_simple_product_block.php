<?php
/**
 * @var Product $data
 */
?>
<a class="product" href="<?php echo $data->getUrl();?>">
  <?php if( $image = $data->getImage() ) {?>
    <div class="product--image">
      <img src="<?php echo $data->getImage();?>" alt="" />
    </div>
  <?php }?>
  <div class="product--name">
    Арт. <?php echo $data->articul;?>
  </div>
</a>