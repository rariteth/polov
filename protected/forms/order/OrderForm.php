<?php


return array(

  'class' => 'form one-column-form order-form',

  'elementsLayout' => '<div class="form-row"><div class="form-label">{label}</div><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(

    'name' => array(
      'type' => 'text',
    ),

    'phone' => array(
      'type' => 'tel',
      'required' => true
    ),

    'email' => array(
      'type' => 'text',
    ),

    FOrderForm::PAYMENT_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderPaymentForm').'.php',

    FOrderForm::DELIVERY_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderDeliveryForm').'.php',

    'comment' => array(
      'type' => 'textarea',
      'rows' => 4,
      'layout' => '<div class="form-row"><div class="form-field">{input}{error}</div></div>',
      'placeholder' => 'Уточнения к заказу',
    ),
  ),

  'buttons' => array('submit' => array(
    'type' => 'htmlButton',
    'label' => 'Отправить заказ',
    'class' => 'submit-button js-form-submit-button',
  ))
);
