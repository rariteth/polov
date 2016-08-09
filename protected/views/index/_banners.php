<?php
/**
 * @var IndexController $this
 * @var BannerManager $bannerManager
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

<?php if( $bannerManager->isNotEmpty() ) { ?>
  <div class="not-mobile index-action-links normal-m">
    <div class="wrapper group">
      <?php if( $bannerManager->getBannerGroups()[0]->isNotEmpty() ) {?>
        <?php $bannerGroup = $bannerManager->getBannerGroups()[0]?>
        <div class="half-width fl">
          <?php if( $bannerGroup->getElement('line') ) {?>
            <div class="group"><?php echo $bannerGroup->getElement('line')->render();?></div>
          <?php }?>
          <?php if( $bannerGroup->getElement('2/3') || $bannerGroup->getElement('1/3') ) {?>
            <div class="group">
              <?php if( $bannerGroup->getElement('2/3') ) {?>
                <div class="two-thirds-width fl"><?php echo $bannerGroup->getElement('2/3')->render();?></div>
              <?php }?>
              <?php if( $bannerGroup->getElement('1/3') ) {?>
                <div class="one-third-width fr"><?php echo $bannerGroup->getElement('1/3')->render();?></div>
              <?php }?>
            </div>
          <?php }?>
        </div>
      <?php }?>

      <?php if( $bannerManager->getBannerGroups()[1]->isNotEmpty() ) {?>
        <?php $bannerGroup = $bannerManager->getBannerGroups()[1]?>
        <div class="half-width fr">
          <?php if( $bannerGroup->getElement('line') ) {?>
            <div class="group"><?php echo $bannerGroup->getElement('line')->render();?></div>
          <?php }?>
          <?php if( $bannerGroup->getElement('2/3') || $bannerGroup->getElement('1/3') ) {?>
            <div class="group">
              <?php if( $bannerGroup->getElement('1/3') ) {?>
                <div class="one-third-width fl"><?php echo $bannerGroup->getElement('1/3')->render();?></div>
              <?php }?>
              <?php if( $bannerGroup->getElement('2/3') ) {?>
                <div class="two-thirds-width fr"><?php echo $bannerGroup->getElement('2/3')->render();?></div>
              <?php }?>
            </div>
          <?php }?>
        </div>
      <?php }?>
    </div>
  </div>
<?php } ?>

