<?php
$fastOrder = Yii::app()->controller->basket->ui->getFastOrderUI();
return array(
  'id' => $fastOrder->formId,

  'class' => 'form one-column-form fast-order-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(
    '<div class="fast-order-form__caption">Контактная информация*</div>',

   'name' => array(
      'type' => 'text',
      'placeholder' => 'Имя',
    ),

   'phone' => array(
      'type' => 'tel',
      'class' => 'inp js-autofocus-inp',
      'placehoder' => 'Телефон',
    ),

   'email' => array(
      'type' => 'text',
      'placeholder' => 'Email',
    ),

    '<div class="form-hint">',
      'Нажимая на кнопку «Оформить заказ», я подтверждаю, что ознакомлен и согласен с <a href="/politika_konfidencialnosti/" class="nowrap" target="_blank">Политикой конфиденциальности</a> и <a href="/publichnaya_oferta/" target="_blank" target="_blank">Публичной офертой</a> и даю письменое согласие на обработку своих персональных данных.',
    '</div>'
  ),

  'buttons' => array(
    $fastOrder->buttonSubmit(
      'Оформить заказ',
      array('class' => 'submit-button')
    ),
  )
);
