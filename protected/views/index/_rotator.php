<?php
/**
 * @var IndexController $this
 * @var Banner[]|array $rotator
 */
?>

<?php if( !empty($banners) ) { ?>
  <div class="actions-rotator js-slideshow">
    <?php foreach($banners as $banner) { ?>
      <div class="item"<?php echo $banner->image ? ' style="\background-url(\"'.$banner->image.'\");\"' : ''?>>
        <div class="wrapper">
          <?php echo $banner->code;?>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } ?>