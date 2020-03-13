<?php
$requestProduct = Yii::app()->controller->basket->ui->getRequestUI();

$elementLayout = '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>';

return array(
  'id' => $requestProduct->formId,

  'class' => 'form one-column-form',

  'title' => '<legend class="form__fieldset-caption text-center">Контактная информация*</legend>',

  'description' => '<div class="form-hint">Нажимая на кнопку «Оформить заказ», я подтверждаю, что ознакомлен и согласен с <a href="/politika_konfidencialnosti/" class="nowrap" target="_blank">Политикой конфиденциальности</a> и <a href="/publichnaya_oferta/" target="_blank">Публичной офертой</a> и даю письменое согласие на обработку своих персональных данных.</div>',

  'layout' => "<fieldset class=\"form__fieldset\">{title}\n{elements}\n</fieldset>\n<div class=\"form-submit\">{buttons}</div>\n{description}",

  'elements' => array(
   'name' => array(
     'type' => 'text',
     'placeholder' => 'Имя',
     'layout' => $elementLayout
   ),

   'phone' => array(
     'type' => 'tel',
     'class' => 'inp js-autofocus-inp',
     'placeholder' => 'Телефон*',
     'layout' => $elementLayout
   ),

   'email' => array(
     'type' => 'text',
     'placeholder' => 'Email',
     'layout' => $elementLayout
   ),
  ),

  'buttons' => array(
    $requestProduct->buttonSubmit(
      'Отправить заказ',
      array('class' => 'submit-button')
    ),
  )
);
