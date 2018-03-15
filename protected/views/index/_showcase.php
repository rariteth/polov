<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>
<?php if( $showcase->count() ) { ?>
  <div class="vitrine-tabs js-tabs">
    <ul class="tabs-nav">
      <?php foreach($showcase as $tab) { ?>
        <li>
          <a href="#<?php echo $tab->prefix?>">
            <?php echo $tab->name?>
          </a>
        </li>
      <?php } ?>
    </ul>

    <div class="tabs-content no-overflow">
      <?php foreach($showcase as $tab) { ?>
        <div class="tabs-panel" id="<?php echo $tab->prefix?>">
          <div class="wrapper wide">
            <?php $this->widget('FListView', array(
              'id' => 'showcase-list-'.$tab->index,
              'itemsCssClass' => 'vitrine tile-view',
              'dataProvider' => $tab->getRandomDataProvider(),
              'itemView' => '/product/_product_block',
              'listName' => 'Хиты продаж'
            ));?>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>