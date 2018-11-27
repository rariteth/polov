<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\Filter $filter
 */
?>
<?php if( $items = $filter->getSelectedItems() ) { ?>
<fieldset class="filter--group filter--group_static">
  <div class="filter--group-caption">Ваш выбор</div>
  <div class="filter--group-body">
    <div class="filter--radio-group">
      <div class="item">
        <?php foreach($items as $item) { ?>
          <?php if( $item instanceof \argilla\filter\components\elements\items\FilterElementItemSelected ) { ?>
            <div class="selected-item">
              <?php echo $item->label?>
            </div>
          <?php } else {?>
            <div class="selected-item">
              <?php echo $item->getParent()->label.': '.$item->label ?>
              <?php $item->ui()->renderRemoveButton('[X]', ['class' => 'selected-item--remove'])?>
            </div>
          <?php }?>
        <?php } ?>

        <?php echo $filter->ui()->form()->renderClearFilterButton('Сбросить фильтры', ['class' => 'filter--reset-button', 'rel' => 'nofollow'], true, '<div class="text-center">{link}</div>');?>
      </div>
    </div>
  </div>
</fieldset>
<?php }?>
