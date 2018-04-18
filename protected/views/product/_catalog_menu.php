<?php
/**
 * @var IndexController $this
 */
?>
<section class="catalogue-menu-section not-mobile js-catalog-menu-ajax-block">
  <div class="wrapper">

    <div class="catalogue-menu-subsection">
      <div class="catalogue-menu-section--caption">Каталог товаров</div>
    </div>

    <?php foreach($this->getMenuBuilder()->getPartitionSectionTypeMenu() as $partition) { ?>
    <div class="catalogue-menu-subsection not-mobile">
      <?php echo CHtml::link($partition['label'], $partition['url'], ['class' => 'catalogue-menu-section--subcaption'])?>
      <div class="row">
        <?php foreach($partition['items'] as $section) { ?>
        <div class="column column_3">
          <div class="catalogue-menu">
            <?php echo CHtml::link($section['label'], $section['url'], ['class' => 'catalogue-menu--section'])?>
            <ul>
              <?php foreach($section['items'] as $type) { ?>
              <li><?php echo CHtml::link($type['label'], $type['url'])?></li>
              <?php } ?>
            </ul>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
    <?php } ?>
  </div>
</section>
