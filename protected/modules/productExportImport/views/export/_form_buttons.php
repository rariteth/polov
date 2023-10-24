<div class="pull-right">

  <?php $this->widget('BButton', array(
    'label' => 'Выгрузить',
    'buttonType' => BButton::BUTTON_LINK,
    'url' => $this->createUrl('exportRun'),
    'popupDepended' => true,
  )); ?>
        

</div>
