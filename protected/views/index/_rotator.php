<?php
/**
 * @var IndexController $this
 * @var Banner[]|array $rotator
 */
?>

<?php if( !empty($banners) ) { ?>
  <div class="actions-rotator js-slideshow">
    <?php foreach($banners as $banner) { ?>
      <div class="item" style="<?php echo ($banner->image ? ' background-image: url(\''.$banner->image.'\');' : '')?>">
        <div class="wrapper">
          <?php echo $banner->code;?>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } ?>
