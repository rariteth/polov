<?php
/**
 * @var \argilla\modules\project\controllers\ProjectController $this
 * @var \argilla\modules\project\models\Project $data
 * @var CWidget $widget
 */
?>

<a class="item" href="<?php echo $data->getUrl();?>">
  <div class="item__image">
    <?php if( $image = $data->getImage('main') ) {?>
      <img src="<?php echo $image->pre;?>" alt="">
    <?php }?>
  </div>
  <div class="item__caption">
    <?php echo $data->name;?>
  </div>
  <?php if( !empty($widget->skin['showDescription']) ) {?>
    <div>
      <?php echo $data->description;?>
    </div>
  <?php }?>
</a>