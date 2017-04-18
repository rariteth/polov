<?php
return array(
  'class' => 'form two-columns-form registration-form centered-form',

  'elements' => array(
    'login' => array('type' => 'text', 'placeholder' => 'Логин'),

    'email' => array('type' => 'text', 'placeholder' => 'E-mail'),

    'password' => array('type' => 'password', 'placeholder' => 'Пароль'),

    'confirmPassword' => array('type' => 'password', 'placeholder' => 'Подтверждение пароля'),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(
        'name' => array('type' => 'text', 'placeholder' => 'Имя'),
       )
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'label' => 'Зарегистрироваться',
      'class' => 'submit-button'
    ),
  ),
);