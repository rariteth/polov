<?php
/**
 * @var BGridSettings[] $gridItems
 */
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->widget('backend.modules.product.components.filterAttributesHelper.FilterAttributesWidget', ['form' => $form, 'model' => null])?>

<ul id="sortable1" class="connectedSortable">
  <li class="ui-state-default">Item 1</li>
  <li class="ui-state-default">Item 2</li>
  <li class="ui-state-default">Item 3</li>
  <li class="ui-state-default">Item 4</li>
  <li class="ui-state-default">Item 5</li>
</ul>

<ul id="sortable2" class="connectedSortable">
  <?php foreach($gridItems as $item) {?>
    <li class="ui-state-highlight"><?php echo $item['name']?></li>
  <?php }?>
</ul>

<script>
  $( function() {
    $( "#sortable1, #sortable2" ).sortable({
      connectWith: ".connectedSortable"
    });
  } );
</script>