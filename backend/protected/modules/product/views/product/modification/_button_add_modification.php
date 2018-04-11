<?php
/**
 * @var BController $this
 */
?>
<div class="pull-right">
  <?php $this->widget('BButton', array(
    'label' => 'Добавить',
    'url' => $this->createUrl('create', array('modificationParent' => Yii::app()->request->getParam('id'))),
    'type' => 'primary',
    'popupDepended' => true,
  )); ?>
</div>