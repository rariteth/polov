<?php
return array(

  'class' => 'form two-columns-form order-form',

  'elements' => array(

    'name' => array(
      'type' => 'text'
    ),

    'phone' => array(
      'type' => 'tel'
    ),

    'email' => array(
      'type' => 'text'
    ),

    FOrderForm::PAYMENT_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderPaymentForm').'.php',

    FOrderForm::DELIVERY_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderDeliveryForm').'.php',

    'comment' => array(
      'type' => 'textarea'
    ),
  ),

  'buttons' => array('submit' => array(
    'type' => 'htmlButton',
    'label' => 'Оформить заявку',
    'class' => 'js-order-submit-button submit-button',
    'data-event' => 'click',
    'data-event-name' => 'order.submit'
  ))
);