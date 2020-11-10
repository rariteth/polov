<?php
return array(
  'class' => 'form one-column-form',
  'elements' => array(
    'name' => array(
      'type' => 'text',
    ),
    'phone' => array(
      'type' => 'tel',
    ),
    'email' => array(
      'type' => 'text',
    ),
    'question' => array(
      'type' => 'textarea',
    ),
    'url' => array(
      'type' => 'hidden',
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
