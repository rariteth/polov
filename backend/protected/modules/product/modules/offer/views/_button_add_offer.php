<?php
/**
 * @var BController $this
 * @var BProductOption $model
 * @var BGridView $grid
 */
?>
<div class="pull-right">
  <?php
  $this->widget('BAssignerButton', array(
    'label' => 'Добавить',
    'assignerOptions' => array(
      'iframeUrl' => $this->createUrl("/product/offer/offer/create", array('product_id' => $model->id, 'popup' => true)),
      'updateGridId' => $grid->id
    ),
    'type' => 'info',
    'popupDepended' => true,
  ));
  ?>
</div>