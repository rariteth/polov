<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var Banner[] $banners
 * @var Banner $right
 * @var Filter $selection
 */
?>
<?php if( !empty($banners) ) {?>
  <div class="wrapper">
    <?php /*
    <section class="homepage-actions extra-actions">
      <a href="/rezhim_raboty_magazina_do_9_ijunya/" class="action">
        <img src="/i/attention-pic.jpg" alt="" />
        <div class="action--inner">
          <div class="bb">Уважаемые клиенты!</div>
          <div class="action--text">До 9 июня из-за технических накладок возможны небольшие задержки в обработке Ваших заявок. Если это произойдет именно с Вашей заявкой, мы извинимся и компенсируем неудобства приятным бонусом!</div>
        </div>
      </a>
    </section>
    */ ?>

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
          <?php echo $right->code?>
        </a>
      <?php }?>
    </section>
  </div>
<?php }?>

<?php if( !$selection->getState()->isEmpty() || !empty(Yii::app()->request->getPost('selection')) ) {?>
  <?php $this->renderPartial('_selection', $_data_);?>
<?php } else {?>
  <?php if( $this->beginCache('index/selection', ['dependency' => CacheDependency::getInstance()->getFilterDependency()]) ) { ?>
    <?php $this->renderPartial('_selection', $_data_);?>
    <?php $this->endCache() ?>
  <?php }?>
<?php }?>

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

<?php if( $this->beginCache('index/showcase', array('duration' => 1070, 'dependency' => CacheDependency::getInstance()->getFilterDependency()))) { ?>
  <?php if( $this->getShowCase()->isNotEmpty() ) {?>
    <div class="wrapper text-center">
      <div class="h1 thin m15">Хиты <span class="bb">продаж</span></div>
    </div>

    <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
  <?php }?>
<?php $this->endCache(); } ?>

<?php echo $this->textBlockRegister('Лучшие подборки на главной', '') ?>