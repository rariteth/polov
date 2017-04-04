<?php
return array(
  'type' => 'form',

  'layout' => "{elements}\n",

  'elements' => array(

    'payment_type_id' => array(
      'layout' => '<div class="form-row">{input}{error}</div>',
      'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(OrderPaymentType::model()->findAll(), 'id', 'name'),
      'template' => '<div class="radio-item"><label class="radio js-radio">{input}{labelTitle}</label></div>',
    ),


    'system_payment_type_id' => array(
      'template' => '<div class="payment-input">{input}{label}</div> ',
      'class' => 'hidden',
      'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(PlatronPaymentType::model()->findAll(), 'id', 'image'),
    ),
  )
);