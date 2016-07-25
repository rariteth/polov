<?php
/**
 * @var IndexController $this
 * @var Banner[] $banners
 * @var Banner[] $rotator
 * @var Banner $banner
 */
?>

<?php if( !empty($rotator) ) { ?>
  <div class="main-rotator js-slideshow normal-m not-mobile">
    <?php foreach($rotator as $banner) { ?>
      <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
    <?php } ?>
  </div>
<?php } ?>

<?php if( $rotator = Banner::model()->filterMobile($rotator) ) { ?>
  <div class="main-rotator js-slideshow normal-m only-mobile">
    <?php foreach($rotator as $banner) { ?>
      <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->mobileImage?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
    <?php } ?>
  </div>
<?php } ?>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links normal-m">
    <div class="wrapper group">
      <div class="half-width fl">
        <?php if( $banner = Arr::cut($banners, 0) ) { ?>
        <div class="group">
          <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
        </div>
        <?php } ?>

        <div class="group">
          <?php if( $banner = Arr::cut($banners, 1) ) { ?>
          <div class="two-thirds-width fl">
            <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
          </div>
          <?php } ?>

          <?php if( $banner = Arr::cut($banners, 2) ) { ?>
          <div class="one-third-width fr">
            <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
          </div>
          <?php } ?>
        </div>
      </div>

      <div class="half-width fr">
        <?php if( $banner = Arr::cut($banners, 3) ) { ?>
        <div class="group">
          <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
        </div>
        <?php } ?>

        <div class="group">
          <?php if( $banner = Arr::cut($banners, 4) ) { ?>
          <div class="one-third-width fl">
            <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
          </div>
          <?php } ?>

          <?php if( $banner = Arr::cut($banners, 5) ) { ?>
          <div class="two-thirds-width fr">
            <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt="<?php echo CHtml::encode($banner->title)?>" /></a>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
<?php } ?>

