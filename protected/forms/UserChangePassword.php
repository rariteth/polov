<?php
return array(
  'class' => 'form one-column-form auth-form profile-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(
    'oldPassword' => array(
      'type' => 'password',
      'placeholder' => 'Старый пароль',
    ),

    'password' => array(
      'type' => 'password',
      'placeholder' => 'Новый пароль',
    ),

    'confirmPassword' => array(
      'type' => 'password',
      'placeholder' => 'Введите новый пароль ещё раз',
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'label' => 'Сохранить',
      'class' => 'submit-button small'
    ),
  ),
);
