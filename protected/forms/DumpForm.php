<?php
$rentOrder = Yii::app()->controller->basket->ui->getDumpOrderUI();
return array(
  'class' => '',
  'id' => $rentOrder->formId,
  'elementsLayout' => '<div class="form-row"> <div class="form-label">{label}</div><div class="form-field">{input}{error}</div></div>',
  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя',
    ),
    'count' => array(
      'type' => 'number',
      'value' => '',
      'class' => 'inp',
    ),
    'delivery_date' => array(
      'type' => 'date',
      'class' => 'inp',
      'placeholder' => 'Срок поставки',
    ),
    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Телефон',
    ),
  ),
  'buttons' => array(
    $rentOrder->buttonSubmit(
      'Отправить',
      array('class' => 'submit-button btn orange-btn')
    ),
  ),
);
