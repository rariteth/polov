<?php
/**
 * @var ProductCategory[] $popularCategories
 * @var ProductCategory[] $categories
 * @var array $menu
 */
?>
<div class="brands-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="brands-page--caption"><?php echo Yii::app()->meta->setHeader('Популярные бренды')?></h1>

    <?php if( !empty($popularCategories) ) { ?>
    <ul class="brands-page--popular brands-page--menu js-brands-menu">
      <?php foreach($popularCategories as $category) { ?>
      <li class="item">
        <div class="item--logo js-item-trigger">
          <img src="<?php echo $category->imagePopular?>" alt="<?php echo $category->name?>" />
        </div>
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
    <?php } ?>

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