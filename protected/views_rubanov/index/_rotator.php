<?php
/**
 * @var IndexController $this
 * @var Banner[]|array $rotator
 */
?>
<?php if( !empty($rotator) ) { ?>
  <div class="actions-rotator js-slideshow">
    <?php foreach($rotator as $banner) { ?>
      <div class="item">
        <div class="wrapper">
          <div class="item--caption"><?php echo CHtml::encode($banner->title)?></div>
          <div class="item--text">
            <?php echo $banner->code ?>
          </div>
          <a class="item--link" href="<?php echo $banner->url?>">Перейти в каталог</a>
        </div>
      </div>
    <?php }?>
  </div>
<?php }?>
