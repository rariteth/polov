<?php
$fastOrder = Yii::app()->controller->basket->ui->getFastOrderUI();
return array(
  'id' => $fastOrder->formId,

  'class' => 'form fast-order-form',

  'elements' => array(
   'name' => array('type' => 'text'),

   'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),

   'email' => array('type' => 'text'),

    '<div class="form-hint">',
      'Нажимая на кнопку Заказать звонок, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменое согласие на обработку своих персональных данных.',
    '</div>'
  ),

  'buttons' => array(
    $fastOrder->buttonSubmit(
      'Оформить заказ',
      array('class' => 'submit-button')
    ),
  )
);