<?php
/**
 * @var IndexController $this
 * @var ProductCategory[] $categories
 * @var array $_data_
 */
?>

<?php $this->renderPartial('_banners', $_data_)?>

<div class="only-mobile index-links">
  <div class="wrapper">
    <div class="index-links-container level-1-paddings">
      <a href=""><span>Велосипеды</span></a>
      <a href=""><span>Фитнес</span></a>
      <a href=""><span>Зимний спорт</span></a>
      <a href=""><span>Активный отдых и туризм</span></a>
      <a href="" class="highlighted"><span>Акции и скидки</span></a>
      <a href="" class="highlighted"><span>Услуги</span></a>
    </div>
  </div>
</div>

<?php //$this->renderPartial('_actions', $_data_)?>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php if( !empty($categories) ) { ?>
<div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
  <div class="h3 uppercase normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

  <div class="brands-carousel mobile-toggler--body">
    <ul class="js-brands-carousel">
      <?php foreach($categories as $category) { ?>
      <?php if( !empty($category->image) ) { ?>
        <li><a href="<?php echo $this->createUrl('product/category', array('category' => $category->url))?>"><img src="<?php echo $category->image?>" alt="" /></a></li>
      <?php } ?>
      <?php } ?>
    </ul>
  </div>
</div>
<?php } ?>

<div class="double-m mobile-m0">
  <div class="index-description-block">
    <div class="wrapper">
      <div class="inner">
        <?php echo $this->textBlockRegister('Текст на главной')?>
      </div>
    </div>
  </div>
</div>

<?php $this->renderPartial('/_shop_features')?>
<?php //$this->renderPartial('_responses')?>