<?php
return array(
  'id' => Yii::app()->controller->basket->fastOrderFormId,

  'class' => 'form two-columns-form one-click-form',

  'elements' => array(
   'name' => array('type' => 'text'),

   'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),

   'email' => array('type' => 'text'),
  ),

  'buttons' => array(
    Yii::app()->controller->basket->buttonSubmitFastOrder(
      'Отправить заявку',
      array('class' => 'btn green-btn h33btn p12btn s18 medium uppercase')
    ),
  )
);