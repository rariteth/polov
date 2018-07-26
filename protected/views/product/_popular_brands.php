<?php
/**
 * @var ProductCategory[] $popularCategories
 * @var array $menu
 */
?>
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