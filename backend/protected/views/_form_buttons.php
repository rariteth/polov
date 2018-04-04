<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>
<div class="navbar text-right">
  <?php $this->widget('BButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'htmlOptions' => array(
      'class' => 'btn-flat',
    ),
    'label' => $model->isNewRecord ? 'Создать' : 'Применить',
    'popupDepended' => false,
  )); ?>

  <?php $this->widget('BButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'htmlOptions' => array(
      'class' => 'btn-flat',
      'name' => 'action',
      'value' => 'index',
    ),
    'label' => 'Сохранить',
    'popupDepended' => true,
  )); ?>

  <?php $this->widget('BButton', array(
    'type' => 'danger',
    'htmlOptions' => array(
      'class' => 'btn-flat',
    ),
    'label' => 'Закрыть',
    'url' => $this->getBackUrl(),
    'popupDepended' => true,
  )); ?>
</div>