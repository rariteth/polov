<?php
$requestProduct = Yii::app()->controller->basket->ui->getRequestUI();
return array(
  'id' => $requestProduct->formId,

  'class' => 'form fast-order-form',

  'elements' => array(
   'name' => array('type' => 'text'),

   'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),

   'email' => array('type' => 'text'),

    '<div class="form-hint">',
    'Нажимая на кнопку Оформить заявку, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменое согласие на обработку своих персональных данных.',
    '</div>'
  ),

  'buttons' => array(
    $requestProduct->buttonSubmit(
      'Оформить заказ',
      array('class' => 'submit-button')
    ),
  )
);