<?php
return array(
  'class' => 'form two-columns-form profile-form',

  'elements' => array(
    'login' => array('type' => 'text'),

    'email' => array('type' => 'text'),

    'password' => array('type' => 'password'),

    'confirmPassword' => array('type' => 'password'),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(

        'name' => array('type' => 'text'),

        'address' => array('type' => 'text'),

        'phone' => array('type' => 'tel'),

        'not_send_notification' => array(
          'layout' => '<div class="form-row"><div class="form-label"></div><div class="form-field"><label class="checkbox js-checkbox">{input} {label}</label>{hint}{error}</div></div>',
          'type' => 'checkbox',
        ),
      )
    ),
  ),

  // 'description' => '<div class="form-hint"><span class="required">*</span> - поля обязательны для заполнения</div>',

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'label' => 'Сохранить',
      'class' => 'submit-button small'
    ),
  ),
);