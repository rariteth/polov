<?php
$fastOrder = Yii::app()->controller->basket->ui->getFastOrderUI();

return array(
  'id' => $fastOrder->formId,

  'class' => 'form one-column-form fast-order-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>',

  'elements' => array(
   'name' => array(
     'type' => 'text',
     'placeholder' => 'Имя получателя'
   ),

   'phone' => array(
     'type' => 'tel',
     'class' => 'inp js-autofocus-inp',
     'placeholder' => 'Телефон для связи*'
   ),

   'email' => array(
     'type' => 'text',
     'placeholder' => 'Email'
   ),

    '<div class="form-hint">',
      'Нажимая кнопку Оформить заказ, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменное согласие на обработку своих персональных данных',
    '</div>'
  ),

  'buttons' => array(
    $fastOrder->buttonSubmit(
      'Оформить заказ',
      array('class' => 'submit-button')
    ),
  )
);