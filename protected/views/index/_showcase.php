<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>

<?php if( $showcase->count() ) { ?>
<section class="homepage-vitrine-tabs">
  <div class="wrapper">
    <div class="tabs tabs--default js-tabs">
      <ul class="tabs-nav">
        <?php foreach($showcase as $tab) { ?>
          <li><a href="#<?php echo $tab->prefix?>"><?php echo $tab->name?></a></li>
        <?php } ?>
      </ul>

      <div class="tabs-content">

        <?php foreach($showcase as $tab) { ?>
        <div class="tabs-panel" id="<?php echo $tab->prefix?>">
          <?php $this->widget('FListView', array(
            'id' => 'showcase-list-'.$tab->index,
            'itemsCssClass' => 'vitrine vitrine_three-lines',
            'dataProvider' => $tab->getRandomDataProvider(),
            'itemView' => '/product/_product_block',
            'template' => '{items}',
            'beforeItemsBlock' => $this->textBlock('index_before_vitrine_'.$tab->index),
            'afterItemsBlock' => $this->textBlock('index_after_vitrine_'.$tab->index),
          ));?>

          <a class="homepage-vitrine-tabs__more-link" href="<?php echo $tab->getUrl() ?>">Смотреть все</a>
        </div>
        <?php } ?>

      </div>
    </div>
  </div>
</section>
<?php } ?>
