<?php
return array(
  'class' => 'form one-column-form js-quiz-feedback-form',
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
/*    'comment' => array(
      'type' => 'textarea',
    ),*/
    'result' => [
      'type' => 'hidden',
      'visible' => true
    ],
    'condition' => [
      'type' => 'hidden',
      'visible' => true
    ]
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Отправить'
    ),
  ),
);
