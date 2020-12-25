<?php
/**
 * @var IndexController $this
 * @var BannerList $bannerList
 */
?>
<?php if($bannerList->isNotEmpty()) {?>
  <section class="portfolio-section">
    <div class="wrapper">
      <div class="portfolio-section__caption caption">Готовые решения для&nbsp;дома</div>
      <div class="portfolio-section__slider-container">
        <div class="portfolio-section__slider js-slideshow">
          <?php foreach($bannerList->getElements('full') as $banner) { ?>
            <?php if( $banner->url ) {?>
              <a class="item" <?php echo $banner->new_window ? ' target="_blank"' : ''?>  href="<?php echo $banner->url?>">
            <?php } else {?>
                <a class="item">
            <?php }?>
            <div class="item__bg not-small-mobile" style="<?php echo ($banner->image ? ' background-image: url(\''.$banner->image.'\');' : '')?>"></div>
            <div class="item__bg only-small-mobile" style="<?php echo ($banner->mobileImage ? ' background-image: url(\''.$banner->mobileImage.'\');' : '')?>"></div>
          </a>
          <?php }?>
        </div>
        <div class="portfolio-section__slider-controls js-slider-controls"></div>
      </div>
    </div>
  </section>
<?php }?>
