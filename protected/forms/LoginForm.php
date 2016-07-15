<?php
return array(
  'class' => 'form two-columns-form callback-form centered-form',

  'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

  'elements' => array(

    'login' => array(
      'id' => 'popup-login',
      'type' => 'text',
    ),

    'password' => array(
      'id' => 'popup-password',
      'type' => 'password',
    ),

    'rememberMe' => array(
      'id' => 'popup-remember',
      'label' => 'Запомнить меня',
      'type' => 'checkbox',
      'layout' => '<div class="form-row"><div class="form-label"></div><div class="form-field s14"><div class="fl">{input}{label}</div><div class="fr"><a href="'.Yii::app()->createUrl('user/restore').'">Забыли пароль?</a></div></div></div>'
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'btn green-btn h33btn p12btn s18 uppercase medium',
      'value' => 'Войти'
    ),
  ),
);