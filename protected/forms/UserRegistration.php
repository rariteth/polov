<?php
return array(
  'class' => 'form two-columns-form callback-form centered-form registration-form m30',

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
      'type' => 'button',
      'label' => 'Зарегистрироваться',
      'class' => 'btn green-btn h41btn wide-btn s18'
    ),
  ),
);