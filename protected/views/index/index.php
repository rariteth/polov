<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 */
?>


<?php $this->renderPartial('_rotator', ['bannerList' => $bannerList])?>

<section class="about-company">
  <div class="wrapper">
    <?php echo $this->textBlockRegister('Текст О компании на главной', 'Текст о компании')?>
  </div>
</section>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php /* if (!empty($popularCategories)) {?>
<section class="brands-section">
  <div class="wrapper">
    <div class="brands-section__caption">Популярные бренды</div>
    <div class="brands-list">
      <?php foreach($popularCategories as $category) {?>
      <a class="item" href="<?php echo $category->getUrl() ?>">
        <img src="<?php echo $category->image ?>" alt="<?php echo CHtml::encode($category->name) ?>" />
      </a>
      <?php } ?>
    </div>
    <a class="brands-section__more-link" href="<?php echo $this->createUrl('product/collections') ?>">Все бренды</a>
  </div>
</section>
<?php } */ ?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('homepage-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
