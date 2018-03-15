<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var Banner[] $banners
 * @var Banner $right
 */
?>
<div class="row row_equal-heights">
  <div class="column column_8 column_xl-6 column_sm-12 column_xs-12 no-overflow">
    <?php $this->renderPartial('_rotator', $_data_)?>
  </div>
  <div class="column column_2 column_xl-3 not-small-handheld">
    <a class="teaser-tile" href=""><img src="/f/images/teaser-tile-1.jpg" alt="" /></a>
  </div>
  <div class="column column_2 column_xl-3 not-small-handheld">
    <a class="teaser-tile" href=""><img src="/f/images/teaser-tile-2.jpg" alt="" /></a>
  </div>
</div>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
  <?php $this->endCache(); } ?>

<div class="homepage-text not-mobile">
  <div class="wrapper">
    <div class="homepage-text--caption">Про уют</div>
    <?php echo $this->textBlockRegister('Текст на главной после ротатора')?>
  </div>
</div>

<div class="row row_equal-heights goods-sections goods-sections_one-row">
  <a class="item item_bottom-caption" href="" style="background-image: url('/f/images/cat-1.jpg')">
    <div class="item--caption">садовые
      качели<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_top-caption" href="" style="background-image: url('/f/images/cat-5.jpg')">
    <div class="item--caption">кашпо
      и горшки для цветов<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_bottom-caption" href="" style="background-image: url('/f/images/cat-6.jpg')">
    <div class="item--caption">посуда<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_top-caption" href="" style="background-image: url('/f/images/cat-7.jpg')">
    <div class="item--caption">лестницы
      и стремянки<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_bottom-caption" href="" style="background-image: url('/f/images/cat-8.jpg')">
    <div class="item--caption">гладильные
      доски<i class="arrow-icon"></i></div>
  </a>
  <header class="vitrine--header goods-sections--caption">
    <div class="vitrine--header-content">
      <div class="vitrine--header-caption">Популярные категории</div>
      <div class="vitrine--header-description">
        <p>Начинается дачный сезон, пора обзавестись инструментами и топать на грядки.</p>
        <p>Сделал дело - гуляй смело. Не забудьте купить гамаки и мангалы. У нас большой выбор!</p>
      </div>
    </div>
  </header>
</div>

<div class="row row_equal-heights goods-sections goods-sections_one-row">
  <a class="additional-vitrine--header additional-vitrine--header_with-bg goods-sections--link" href="">
    <div class="additional-vitrine--header-content">
      <div class="additional-vitrine--caption">
        Все<br> категории
        <i class="arrow-icon"></i>
      </div>
    </div>
  </a>
  <a class="item item_top-caption" href="" style="background-image: url('/f/images/cat-9.jpg')">
    <div class="item--caption">вазы
      для цветов<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_bottom-caption" href="" style="background-image: url('/f/images/cat-10.jpg')">
    <div class="item--caption">инвентарь
      для уборки<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_top-caption" href="" style="background-image: url('/f/images/cat-11.jpg')">
    <div class="item--caption">инвентарь
      для сада<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_bottom-caption" href="" style="background-image: url('/f/images/cat-12.jpg')">
    <div class="item--caption">аксессуары
      для ванной<i class="arrow-icon"></i></div>
  </a>
  <a class="item item_top-caption" href="" style="background-image: url('/f/images/cat-13.jpg')">
    <div class="item--caption">кухонные
      весы<i class="arrow-icon"></i></div>
  </a>
</div>

<div class="homepage-text">
  <div class="wrapper">
    <?php echo $this->textBlockRegister('Текст на главной')?>
  </div>
</div>
<div class="brands-section">
  <div class="wrapper">
    <div class="brands-section--caption">Бренды</div>
    <div class="brands-list">
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-2.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-3.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-4.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-5.png" alt="" />
      </a>
    </div>
  </div>
</div>

<?php $this->renderPartial('/_catalogue_menu', $_data_)?>

<?php /*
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

<?php if( !Yii::app()->user->isCallcenterOperator() ) {?>
  <?php if( $this->beginCache('index/showcase', array('duration' => 1070, 'dependency' => CacheDependency::getInstance()->getFilterDependency()))) { ?>
    <?php $this->renderPartial('_showcase_block', $_data_);?>
  <?php $this->endCache(); } ?>
<?php } else {?>
  <?php $this->renderPartial('_showcase_block', $_data_);?>
<?php }?>

<?php echo $this->textBlockRegister('Лучшие подборки на главной', '') ?>
*/?>
