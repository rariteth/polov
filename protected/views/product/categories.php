<?php
/**
 * @var ProductCategory[] $popularCategories
 * @var ProductCategory[] $categories
 * @var array $menu
 * @var array $_data_
 */
?>
<div class="brands-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="brands-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Все бренды')?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="alphabet-filter js-alphabet-filter"></div>


    <?php if( !empty($popularCategories) ) {?>
      <div class="main-brands">
        <?php foreach($popularCategories as $popularCategory) {?>
          <a class="item" href="<?php echo $this->createUrl('product/category', ['category' => $popularCategory->url]);?>">
            <img src="<?php echo $popularCategory->imagePopular;?>" alt="<?php echo CHtml::encode($popularCategory->name);?>">
          </a>
        <?php }?>
      </div>
    <?php }?>

    <div class="country-filter js-country-filter"></div>

    <?php if( !empty($categories) ) { ?>
    <div class="brands-list">
      <?php foreach($categories as $letter => $items) { ?>
      <div class="brands-list__group" data-letter="<?php echo $letter;?>">
        <div class="brands-list__letter"><?php echo $letter?></div>
        <ul>
          <?php foreach($items as $category) { ?>
            <li data-country="<?php echo $category->country ? $category->country : '';?>"><a href="<?php echo $this->createUrl('product/category', ['category' => $category->url]);?>"><?php echo $category->name?></a></li>
          <?php }?>
        </ul>
      </div>
      <?php } ?>
    </div>
    <?php } ?>
  </div>

</div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('brands-critical.css')?>



<?php /*

<div class="brands-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="brands-page--caption"><?php echo Yii::app()->meta->setHeader('Популярные бренды')?></h1>

    <?php $this->renderPartial('_popular_brands', $_data_);?>

    <div class="brands-page--caption brands-page--caption_list-caption">Все бренды</div>

    <?php if( !empty($categories) ) { ?>
    <div class="brands-page--brands-list brands-page--menu js-brands-menu">
      <?php foreach($categories as $letter => $items) { ?>
      <div class="list-group">
        <div class="list-group--letter"><?php echo $letter?></div>
        <ul class="list-group--items">
          <?php foreach($items as $category) { ?>
          <li class="item">
            <div class="item--trigger js-item-trigger"><?php echo $category->name?></div>
            <div class="item--details">
              <?php if( isset($menu[$category->id]) && !empty($menu[$category->id]['items']) ) { ?>
              <ul class="item--details-menu js-popular-brands-menu">
                <?php foreach($menu[$category->id]['items'] as $type) { ?>
                  <li><?php echo CHtml::link($type['label'], $type['url'])?></li>
                <?php } ?>
              </ul>
              <?php } ?>
              <div class="item--details-caption"><?php echo $category->name?></div>
              <div class="item--details-text">
                <?php echo $category->notice?>
              </div>
            </div>
          </li>
          <?php } ?>
        </ul>
      </div>
      <?php } ?>
    </div>
    <?php } ?>
  </div>
</div>
 */