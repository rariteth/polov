<?php
return array(
  'class' => 'form one-column-form auth-form',

  'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

  'elements' => array(
    'login' => array(
      'type' => 'text',
      'placeholder' => 'Логин',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    'email' => array(
      'type' => 'text',
      'placeholder' => 'E-mail',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    'password' => array(
      'type' => 'password',
      'placeholder' => 'Пароль',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    'confirmPassword' => array(
      'type' => 'password',
      'placeholder' => 'Подтверждение пароля',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(
        'name' => array(
          'type' => 'text',
          'placeholder' => 'Имя',
          'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
        ),
        'phone' => array(
          'type' => 'tel',
          'placeholder' => 'Телефон',
          'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
        )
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
