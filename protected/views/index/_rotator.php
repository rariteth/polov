<?php
/**
 * @var IndexController $this
 * @var BannerList $bannerList
 */
?>

<section class="homepage-slider-container">
  <div class="homepage-slider js-homepage-slider">
    <?php foreach($bannerList->getElements('full') as $banner) { ?>
    <div class="item">
      <div class="item__bg not-small-mobile" style="<?php echo ($banner->image ? ' background-image: url(\''.$banner->image.'\');' : '')?>"></div>
      <div class="item__bg only-small-mobile" style="<?php echo ($banner->mobileImage ? ' background-image: url(\''.$banner->mobileImage.'\');' : '')?>"></div>
      <?php if($banner->url) {?>
        <a class="item__overlay" href="<?php echo $banner->url?>"></a>
      <?php } ?>
      <div class="item__wrapper">
        <?php echo $banner->code?>
      </div>
    </div>
    <?php } ?>
  </div>

  <div class="homepage-slider__controls"></div>
  <div class="homepage-slider__progress"><div class="homepage-slider__progressbar"></div></div>

  <?php /*
  <div class="side-rotator js-slideshow">
    <?php foreach($bannerList->getElements('1/3') as $banner) { ?>
      <?php echo $banner->code?>
    <?php } ?>
  </div>
  */ ?>
</section>
