<?php
/**
 * @var BController $this
 */
?>
<div class="s-buttons s-buttons-top text-right">
  <?php $this->widget('BButton', array(
    'label' => 'Добавить',
    'url' => $this->createUrl('create', array('modificationParent' => Yii::app()->request->getParam('id'))),
    'type' => 'primary',
    'popupDepended' => true,
  )); ?>
</div>