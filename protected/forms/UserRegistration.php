<?php
$layout = '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>';
$layoutPass = '<div class="form-row"><div class="form-field">{input}<button class="toggle-password-inp js-toggle-password"></button>{hint}{error}</div></div>';

return array(
  'class' => 'fform one-column-form small-form auth-form',

  'elements' => array(

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(
        'name' => array(
          'type' => 'text',
          'placeholder' => 'Имя',
          'layout' => $layout
        ),
        'phone' => array(
          'type' => 'tel',
          'placeholder' => 'Телефон',
          'layout' => $layout
        )
      )
    ),

    //'login' => array('type' => 'text', 'placeholder' => 'Логин'),

    'email' => array(
      'type' => 'text',
      'placeholder' => 'E-mail',
      'layout' => $layout
    ),

    'password' => array(
      'type' => 'password',
      'placeholder' => 'Пароль',
      'layout' => $layoutPass
    ),

    'confirmPassword' => array(
      'type' => 'password',
      'placeholder' => 'Подтверждение пароля',
      'layout' => $layoutPass
    ),

    '<div class="form-hint">
      <span class="required">*</span> Нажимая на кнопку "Зарегистрироваться", я подтверждаю, что ознакомлен и&nbsp;согласен с <a href="/politika_konfidencialnosti/" target="_blank">Политикой конфиденциальности</a> и <a href="/publichnaya_oferta/" target="_blank">Публичной офертой</a> и даю письменное согласие на&nbsp;обработку своих персональных данных.
     </div>'
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'label' => 'Зарегистрироваться',
      'class' => 'submit-button'
    ),
  ),
);
