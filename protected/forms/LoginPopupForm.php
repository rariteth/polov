<?php
return array(
  'class' => 'form two-columns-form small-form login-form',

  'elements' => array(

    'login' => array(
      'type'   => 'text',
    ),

    'password' => array(
      'type' => 'password',
    ),

    // 'rememberMe' => array(
    //   'id' => 'popup_remember_me',
    //   'label' => 'Запомнить меня',
    //   'type' => 'checkbox',
    //   'layout' => '<div class="form-row m20">
    //       <div class="form-field">
    //         <a href="'.Yii::app()->createUrl('user/restore').'" class="fr s14">Забыли пароль?</a>
    //         <div class="remember-me-block">{input} {label}</div>
    //       </div>
    //     </div>'
    // ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'htmlSubmit',
      'class' => 'submit-btn login-btn',
      'label' => 'Войти',
    ),
    "<a href=\"".Yii::app()->createUrl('user/registration')."\" class=\"register-btn\">Зарегистрироваться</a>"
  ),
);