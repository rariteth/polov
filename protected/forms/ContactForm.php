<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'name' => array(
      'type' => 'text',
    ),
/*    'phone' => array(
      'type' => 'tel',
    ),
    'email' => array(
      'type' => 'text',
    ),*/
    'question' => array(
      'label' => 'Ваш отзыв',
      'type' => 'textarea',
      'rows' => 3
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Отправить'
    ),
  ),
);
