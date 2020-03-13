<?php
return array(
  'class' => 'form one-column-form small-form auth-form',

   'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

  'elements' => array(

    'login' => array(
      'type' => 'text',
      'placeholder' => 'Email',
    ),

     'password' => array(
       'type' => 'password',
       'placeholder' => 'Пароль',
       'layout' => '<div class="form-row"><div class="form-field">{input}<button class="toggle-password-inp js-toggle-password"></button>{error}</div></div>',
     ),

    'rememberMe' => array(
      'id' => 'popup_remember_me',
      'label' => 'Запомнить меня',
      'type' => 'checkbox',
      'layout' => '<div class="form-row">
          <div class="form-field form-field--remember">
            <label class="checkbox js-checkbox">{input}{label}</label>
            <a href="'.Yii::app()->createUrl('user/restore').'">Забыли пароль? :(</a>
          </div>
        </div>'
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'class' => 'submit-button',
      'label' => 'Войти'
    ),
  ),
);
