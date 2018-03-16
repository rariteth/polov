<?php


return array(

  'class' => 'form order-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(

    'name' => array(
      'type' => 'text',
      'placeholder' => 'Имя'
    ),

    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Телефон*',
      'required' => true
    ),

    'email' => array(
      'type' => 'text',
      'placeholder' => 'Email'
    ),

    FOrderForm::PAYMENT_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderPaymentForm').'.php',

    FOrderForm::DELIVERY_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderDeliveryForm').'.php',

    'comment' => array(
      'type' => 'textarea'
    ),
  ),

  'buttons' => array('submit' => array(
    'type' => 'htmlButton',
    'label' => 'Отправить',
    'class' => 'order-page--aside-button',


  ))
);
