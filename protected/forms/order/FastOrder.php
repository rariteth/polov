<?php
$fastOrder = Yii::app()->controller->basket->ui->getFastOrderUI();
return array(
  'id' => $fastOrder->formId,
  'description' => '<!--noindex--><br><br><p style="font-size: 10px; margin-left: 0px; color: #6d6861;">Нажимая кнопку, Вы даете согласие на обработку<br>персональных данных. Данные используются для<br>обратной связи и НЕ передаются третьим лицам.</p><!--/noindex-->',

  'class' => 'form two-columns-form one-click-form',

  'elements' => array(
   'name' => array('type' => 'text'),

   'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),

   'email' => array('type' => 'text'),

    '<div class="form-hint">',
      'Чтобы получить консультацию, укажите Ваше имя и номер телефона. Наши менеджеры свяжутся с Вами в ближайшее время.',
    '</div>'
  ),

  'buttons' => array(
    $fastOrder->buttonSubmit(
      'Получить консультацию',
      array('class' => 'submit-btn')
    ),
  )
);