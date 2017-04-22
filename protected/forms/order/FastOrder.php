<?php
return array(
  'id' => Yii::app()->controller->basket->ui->fastOrderFormId,

  'class' => 'form two-columns-form one-click-form',

  'elements' => array(
   'name' => array('type' => 'text'),

   'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),

   'email' => array('type' => 'text'),

    '<div class="form-hint">',
      'Чтобы оформить заявку, укажите Ваше имя и номер телефона. Наши менеджеры свяжутся с Вами в ближайшее время',
    '</div>'
  ),


  'buttons' => array(
    Yii::app()->controller->basket->ui->buttonSubmitFastOrder(
      'Оформить заявку',
      array('class' => 'submit-btn')
    ),
  )
);