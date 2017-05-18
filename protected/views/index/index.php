<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var Banner[] $banners
 * @var Banner $right
 */
?>
<?php if( !empty($banners) ) {?>
  <div class="wrapper">
    <section class="homepage-actions">
        <div class="group not-mobile">
          <?php if( $topLeft = Arr::get($banners, 0) ) {?>
            <?php $topLeft->render([], ['class' => 'action top-left']);?>
          <?php }?>
          <?php if( $bottomLeft = Arr::get($banners, 1) ) {?>
            <?php $bottomLeft->render([], ['class' => 'action bottom-left']);?>
          <?php }?>
        </div>

      <?php if( $right = Arr::get($banners, 2) ) {?>
        <?php $right->render([], ['class' => 'action right']);?>
        <a href="<?php echo $right->url;?>" class="only-mobile">
          <img src="<?php echo $right->mobileImage?>"/>
          <div class="action--inner">
            Изысканные
            <div class="bb">французские вина</div>
          </div>
        </a>
      <?php }?>
    </section>
  </div>
<?php }?>

<?php //$this->renderPartial('_selection', $_data_);?>

<?php echo $this->textBlockRegister('Текст на главной после ротатора', '') ?>

<?php if( $mainFeatureText = $this->textBlock('main_features') ) {?>
  <section class="shop-features not-small-mobile m35">
    <div class="wrapper wide">
      <div class="shop-features-list">
        <?php echo $mainFeatureText;?>
      </div>
    </div>
  </section>
<?php }?>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php if( $this->getShowCase()->isNotEmpty() ) {?>
    <div class="wrapper text-center">
      <div class="h1 thin m15">Хиты <span class="bb">продаж</span></div>
    </div>

    <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
  <?php }?>
<?php $this->endCache(); } ?>

<?php echo $this->textBlockRegister('Лучшие подборки на главной', '') ?>