<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>

<div class="pull-right">

  <?php $this->widget('BButton', array(
    'label' => 'Обновить каталог',
    'buttonType' => BButton::BUTTON_LINK,
    'url' => $this->createUrl('refreshCatalog'),
    'popupDepended' => true,
  )); ?>

  <?php $this->widget('BButton', array(
    'label' => 'Импорт',
    'buttonType' => BButton::BUTTON_INPUTSUBMIT,
    'popupDepended' => true,
  )); ?>

</div>
