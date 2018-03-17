<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var Banner[] $banners
 * @var ProductCategory[] $categories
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
    <?php echo $this->textBlockRegister('Текст на главной после витрины')?>
  </div>
</div>

<?php echo $this->textBlockRegister('Популярные категории на главной')?>

<?php echo $this->textBlockRegister('Все категории на главной')?>

<div class="homepage-text">
  <div class="wrapper">
    <?php echo $this->textBlockRegister('Текст на главной')?>
  </div>
</div>

<div class="brands-section">
  <div class="wrapper">
    <div class="brands-section--caption">Бренды</div>
    <div class="brands-list">
      <?php foreach($categories as $category) { ?>
      <a class="item" href="<?php echo $this->createUrl('product/category', ['category' => $category->url])?>">
        <img src="<?php echo $category->image?>" alt="" />
      </a>
      <?php } ?>
    </div>
  </div>
</div>

<?php $this->renderPartial('/_catalogue_menu', $_data_)?>