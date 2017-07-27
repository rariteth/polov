<?php
return array(
  'class' => 'form two-columns-form profile-form',

  'elements' => array(
    'oldPassword' => array('type' => 'password'),

    'password' => array('type' => 'password'),

    'confirmPassword' => array('type' => 'password'),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'label' => 'Сохранить',
      'class' => 'submit-button small'
    ),
  ),
);