<?php
/**
 * @var Showcase|ShowcaseTab[] $similarTabs
 * @var array $_data_
 */
?>
<?php if( !empty($similarTabs) ) { ?>

  <div class="analogs-section js-mobile-spoiler <?php if ($model->dump != ProductDump::NOT_AVAILABLE) { ?> is-collapsed <?php } ?>">
    <div class="wrapper text-center">
      <div class="h1 m15 bb js-mobile-spoiler-anchor">Аналоги</div>
    </div>

    <div class="vitrine-tabs js-tabs js-mobile-spoiler-body">
      <ul class="tabs-nav">
        <?php foreach($similarTabs as $tab) { ?>
          <li><a href="#<?php echo $tab->prefix ?>"><?php if( $similarTabs->count() > 1 ) echo $tab->name ?></a></li>
        <?php } ?>
      </ul>

      <div class="tabs-content no-overflow">
        <?php foreach($similarTabs as $tab) { ?>
          <div class="tabs-panel" id="<?php echo $tab->prefix ?>">
            <div class="wrapper wide">
              <?php $this->widget('FListView', array(
                'listName' => 'Аналоги / ' . $model->name,
                'id' => 'similar_product_list'.$tab->prefix,
                'itemsCssClass' => 'vitrine tile-view',
                'dataProvider' => $tab->getDataProvider(),
                'itemView' => '_product_block',
              ));
              ?>
            </div>
          </div>
        <?php }?>
      </div>
    </div>
  </div>

<?php } ?>