<?php
/**
 * @var IndexController $this
 * @var BannerList $bannerList
 */
?>

<section class="main-rotator-container">
  <div class="main-rotator only-desktop js-slideshow">
    <?php foreach($bannerList->getElements('full') as $banner) { ?>
    <div class="item" style="<?php echo ($banner->image ? ' background-image: url(\''.$banner->image.'\');' : '')?>">
      <?php if($banner->url) {?>
        <a class="item__overlay" href="<?php echo $banner->url?>"></a>
      <?php } ?>
      <?php echo $banner->code?>
    </div>
    <?php } ?>
  </div>

  <div class="main-rotator not-desktop js-slideshow">
    <?php foreach($bannerList->getElements('full') as $banner) { ?>
    <div class="item" style="<?php echo ($banner->mobileImage ? ' background-image: url(\''.$banner->mobileImage.'\');' : '')?>">
      <?php if($banner->url) {?>
        <a class="item__overlay" href="<?php echo $banner->url?>"></a>
      <?php } ?>
      <?php echo $banner->code?>
    </div>
    <?php } ?>
  </div>

  <?php /*
  <div class="side-rotator js-slideshow">
    <?php foreach($bannerList->getElements('1/3') as $banner) { ?>
      <?php echo $banner->code?>
    <?php } ?>
  </div>
  */ ?>
</section>
