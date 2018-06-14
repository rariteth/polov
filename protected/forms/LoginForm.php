<?php
return array(
  'class' => 'form one-column-form auth-form',

  'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

  'elements' => array(

    'login' => array(
      'id' => 'popup-login',
      'type' => 'text',
      'placeholder' => 'Логин',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    'password' => array(
      'id' => 'popup-password',
      'type' => 'password',
      'placeholder' => 'Пароль',
      'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
    ),

    // 'rememberMe' => array(
    //   'id' => 'popup-remember',
    //   'label' => 'Запомнить меня',
    //   'type' => 'checkbox',
    //   'layout' => '<div class="form-row"><div class="form-label"></div><div class="form-field s12"><div class="fl"><label class="checkbox js-checkbox" style="padding-left: 28px">{input} Запомнить меня</label></div><div class="fr"><a href="'.Yii::app()->createUrl('user/restore').'">Забыли пароль?</a></div></div></div>'
    // ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'class' => 'submit-button',
      'label' => 'Войти'
    ),
  ),
);
