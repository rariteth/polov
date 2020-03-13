<?php


return array(

  'class' => 'form one-column-form order-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(

    'name' => array(
      'type' => 'text',
      'placeholder' => 'ФИО',
      'hint' => 'Оплаченные заказы мы выдаём только по паспорту, пожалуйста укажите имя получателя заказа',
      'layout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-static-hint">{hint}</div></div></div>'
    ),

    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Телефон',
      'required' => true
    ),

    'email' => array(
      'type' => 'text',
      'placeholder' => 'Email'
    ),

    FOrderForm::PAYMENT_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderPaymentForm').'.php',

    FOrderForm::DELIVERY_FORM => require Yii::getPathOfAlias(FOrderForm::$DEFAULT_FORMS_PATH.'OrderDeliveryForm').'.php',

    'comment' => array(
      'type' => 'textarea',
      'placeholder' => 'Комментарий',
      'rows' => 6
    ),
  ),

  'buttons' => array('submit' => array(
    'type' => 'htmlButton',
    'label' => 'Отправить заказ',
    'class' => 'submit-button js-form-submit-button',
  ))
);
