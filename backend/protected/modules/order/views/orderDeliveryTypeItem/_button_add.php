<?php
/**
 * @var BController $this
 * @var BOrderDeliveryType $model
 * @var BGridView $grid
 */
?>
<div class="s-buttons s-buttons-top">
  <?php
  $this->widget('BAssignerButton', array(
    'label' => 'Добавить',
    'assignerOptions' => array(
      'iframeUrl' => $this->createUrl("/order/orderDeliveryTypeItem/create", array('order_delivery_type_id' => $model->id, 'popup' => true)),
      'updateGridId' => $grid->id
    ),
    'type' => 'info',
    'popupDepended' => true,
  ));
  ?>
</div>