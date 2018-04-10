<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\Filter $filter
 */
?>
<?php if( $items = $filter->getSelectedItems() ) { ?>
  <div class="filter--group">
    <div class="filter--group-header">
      <div class="filter--group-name">Ваш выбор</div>
    </div>

    <div class="filter--group-body">
      <?php foreach($items as $item) { ?>
        <?php if( $item instanceof \argilla\filter\components\elements\items\FilterElementItemSelected ) { ?>
          <div class="selected-item">
            <?php echo $item->label?>
          </div>
        <?php } else {?>
          <div class="selected-item">
            <?php echo $item->getParent()->label.': '.$item->label ?>
            <?php $item->renderRemoveButton('', ['class' => 'selected-item--remove'])?>
          </div>
        <?php }?>
      <?php } ?>

      <?php if( false ) { ?>
        <div class="text-right">
          <a href="#" class="filter--reset-button">Сбросить фильтры</a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php }?>
