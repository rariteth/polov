<?php
/**
 * @var BProductParamNameController $this
 * @var BProductParamName $model
 */
?>
<div class="pull-right">
<?php $this->widget('BButton', array(
  'label' => 'Добавить группу',
  'url' => array('create', 'parent' => BProductParamName::ROOT_ID),
)); ?>
</div>