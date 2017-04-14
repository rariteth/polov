<?php
return array(
  'class' => 'form two-columns-form small-form callback-form',

  'elements' => array(
    'phone' => array('type' => 'tel', 'class' => 'inp js-autofocus-inp'),
    'name' => array('type' => 'text'),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'button',
      'class' => 'submit-btn',
      'value' => 'Перезвоните мне'
    )
  ),
);