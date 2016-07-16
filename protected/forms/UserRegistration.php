<?php
return array(
  'class' => 'form two-columns-form callback-form centered-form registration-form m30',

  'elements' => array(
    'login' => array('type' => 'text'),

    'email' => array('type' => 'text'),

    'password' => array('type' => 'password'),

    'confirmPassword' => array('type' => 'password'),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(
        'name' => array('type' => 'text'),
       )
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'button',
      'label' => 'Зарегистрироваться',
      'class' => 'btn green-btn h33btn p12btn s18 uppercase medium',
    ),
  ),
);