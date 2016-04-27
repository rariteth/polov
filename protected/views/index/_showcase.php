<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>

<?php if( $showcase->count() ) { ?>
<div id="vitrine-tabs" class="vitrine-tabs js-tabs">
  <ul class="wrapper level-1-paddings tabs-nav">
    <?php foreach($showcase as $tab) { ?>
      <li>
        <a href="#<?php echo $tab->prefix?>">
          <span><?php echo $tab->name?></span>
        </a>
      </li>
    <?php } ?>
  </ul>

  <div class="vitrine-tabs-content light-gray-body">
    <div class="wrapper level-1-paddings">
      <?php foreach($showcase as $tab) { ?>
        <div id="<?php echo $tab->prefix?>" class="tabs-panel">
          <?php $this->widget('FListView', array(
            'id' => 'showcase-list-'.$tab->index,
            'dataProvider' => $tab->getRandomDataProvider(),
            'itemView' => '/product/_product_block',
            'itemsCssClass' => 'vitrine',
          ));?>
        </div>
      <?php } ?>
    </div>
  </div>
</div>
<?php } ?>