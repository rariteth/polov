<?php
return array(
  'class' => 'form two-columns-form callback-form centered-form normal-m',

  'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

  'elements' => array(

    'login' => array(
      'id' => 'popup-login',
      'type' => 'text',
      'placeholder' => 'Логин'
    ),

    'password' => array(
      'id' => 'popup-password',
      'type' => 'password',
      'placeholder' => 'Пароль'
    ),

    'rememberMe' => array(
      'id' => 'popup-remember',
      'label' => 'Запомнить меня',
      'type' => 'checkbox',
      'layout' => '<div class="form-row"><div class="form-label"></div><div class="form-field s12"><div class="fl">{input}{label}</div><div class="fr"><a href="'.Yii::app()->createUrl('user/restore').'">Забыли пароль?</a></div></div></div>'
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'btn green-btn h41btn wide-btn s18',
      'value' => 'Войти'
    ),
  ),
);