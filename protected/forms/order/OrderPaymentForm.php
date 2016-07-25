<?php
return array(
  'type' => 'form',

  'layout' => "{elements}\n",

  'elements' => array(

    'payment_type_id' => array(
      'layout' => '<div class="form-row"><div class="form-field">{input} {hint}{error}</div></div>',
      'template' => '<div class="radio-field">{input}{label}</div>',
      //'template' => '<div class="radio-field payment">{input}{label}</div>',
      //'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(OrderPaymentType::model()->findAll(), 'id', 'label'),
      'class' => 'hidden'
    ),

/*    'system_payment_type_id' => array(
      //'layout' => '<div class="form-row">{input}</div>',
      'template' => '<div class="payment-input">{input}{label}</div> ',
      'class' => 'hidden',
      'separator' => '',
      'type' => 'radiolist',
      'items' => CHtml::listData(PlatronPaymentType::model()->findAll(), 'id', 'image'),
    ),*/
  )
);