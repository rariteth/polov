<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 */
?>
<div class="row row_equal-heights">
  <div class="column column_8 column_xl-6 column_sm-12 column_xs-12 no-overflow">
    <?php $this->renderPartial('_rotator', ['banners' => $bannerList->getElements('2/3')])?>
  </div>

  <?php foreach($bannerList->getElements('1/3') as $banner) {?>
    <div class="column column_2 column_xl-3 only-desktop nova"><a class="teaser-tile" href="<?php echo $banner->url;?>" style="background: url(<?php echo $banner->image?>) no-repeat 0 50% / cover"><span class="teaser-tile--text"><?php echo $banner->code?></span></a></div>
  <?php }?>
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
      <?php foreach($popularCategories as $category) { ?>
      <a class="item" href="<?php echo $this->createUrl('product/category', ['category' => $category->url])?>">
        <div class="item--logo js-item-trigger">
          <img src="<?php echo $category->imagePopular?>" alt="<?php echo $category->name?>" />
        </div>
      </a>
      <?php } ?>
    </div>
  </div>
</div>

<?php $this->renderPartial('/product/_catalog_menu', $_data_)?>
