<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>

<?php if( $showcase->count() ) { ?>
<div id="vitrine-tabs" class="tabs vitrine-tabs js-tabs double-m mobile-m0">
  <ul class="wrapper level-1-paddings tabs-nav">
    <?php foreach($showcase as $tab) { ?>
      <li>
        <a href="#<?php echo $tab->prefix?>">
          <span><?php echo $tab->name?></span>
        </a>
      </li>
    <?php } ?>
  </ul>

  <div class="vitrine-tabs-content">
    <div class="wrapper level-1-paddings">
      <?php foreach($showcase as $tab) { ?>
        <div id="<?php echo $tab->prefix?>" class="tabs-panel">
          <?php $this->widget('FListView', array(
            'id' => 'showcase-list-'.$tab->index,
            'dataProvider' => $tab->getDataProvider(),
            'itemView' => '/product/_product_block',
            'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
            'columnsCount' => 5,
            'productDummy' => '<div class="product product-dummy"></div>'
          ));?>

          <?php if( !empty($tab->getAltName()) ) { ?>
            <div class="text-center">
              <a class="btn blue-btn h33btn p15btn s16 center m15" href="<?php echo $this->createUrl('product/vitrine', array('vitrine' => $tab->getGroupId()))?>"><?php echo $tab->getAltName()?></a>
            </div>
          <?php } ?>

        </div>
      <?php } ?>
    </div>
  </div>
</div>
<?php } ?>
