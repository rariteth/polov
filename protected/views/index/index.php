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
  <div class="about-company--content">
    <?php echo $this->textBlockRegister('Текст О компании на главной', '')?>
  </div>
</section>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php if (!empty($popularCategories)) {?>
<section class="brands-section">
  <div class="brands-section--caption"><span>Популярные фабрики</span></div>
  <div class="wrapper">
    <div class="brands-list">
      <?php foreach($popularCategories as $category) {?>
      <a class="item" href="<?php echo $category->getUrl() ?>">
        <img src="<?php echo $category->image ?>" alt="<?php echo CHtml::encode($category->name) ?>" />
      </a>
      <?php } ?>
    </div>

    <div class="text-center">
      <a class="brands-section--more-link" href="<?php echo $this->createUrl('product/collections') ?>">Все фабрики</a>
    </div>
  </div>
</section>
<?php } ?>

