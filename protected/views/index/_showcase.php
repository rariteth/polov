<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>

<?php if( $showcase->count() ) { ?>
  <section class="vitrine-tabs-section">
    <div class="wrapper">
      <div class="tabs tabs--default tabs--big tabs--handheld-list js-tabs">

        <ul class="tabs-nav">
          <?php foreach($showcase as $tab) { ?>
            <li><a href="#<?php echo $tab->prefix?>"><?php echo $tab->name?></a></li>
          <?php } ?>
        </ul>

        <div class="tabs-content">

          <?php foreach($showcase as $tab) { ?>
          <div class="tabs-panel" id="<?php echo $tab->prefix?>">

            <div class="tabs-handheld-header">
              <div class="tabs-handheld-caption"><?php echo $tab->getName();?></div>
              <a class="vitrine-more" href="<?php echo $tab->getProperty('url') ?>">Смотреть все <i class="icon"></i></a>
            </div>

            <?php $this->widget('FListView', array(
              'id' => 'showcase-list-'.$tab->index,
              'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll css-mobile-vitrine-slider',
              'dataProvider' => $tab->getRandomDataProvider(),
              'itemView' => '/product/_product_block',
              'template' => '{items}',
              'beforeItemsBlock' => $this->textBlock('index_before_vitrine_'.$tab->index),
              'afterItemsBlock' => $this->textBlock('index_after_vitrine_'.$tab->index),
            ));?>

            <a class="vitrine-more only-desktop" href="<?php echo $tab->getProperty('url') ?>">Смотреть все <i class="icon"></i></a>
          </div>
          <?php } ?>

        </div>

      </div>
    </div>
  </section>
<?php } ?>
