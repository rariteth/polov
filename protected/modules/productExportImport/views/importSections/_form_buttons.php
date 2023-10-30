<div class="pull-right">

  <?php $this->widget('BButton', array(
    'label' => 'Загрузить',
    'buttonType' => BButton::BUTTON_SUBMIT,
    'popupDepended' => true,
  )); ?>

  <?php if( $fileUploaded ) {?>
    <?php $this->widget('BButton', array(
      'label' => 'Запустить импорт',
      'buttonType' => BButton::BUTTON_LINK,
      'url' => $this->createUrl('importRun'),
      'popupDepended' => true,
    )); ?>
    
    
  <?php }?>

</div>
