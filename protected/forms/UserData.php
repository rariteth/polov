<?php
return array(
  'class' => 'form one-column-form auth-form profile-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}<div class="form-field-hint">{hint}</div></div></div>',

  'elements' => array(
    'login' => array('type' => 'text'),

    'email' => array('type' => 'text'),

    'password' => array('type' => 'password'),

    'confirmPassword' => array('type' => 'password'),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(

        'name' => array(
          'type' => 'text',
          'placeholder' => 'Имя',
        ),

        // 'address' => array(
        //   'type' => 'text',
        //   'placeholder' => 'Адрес',
        // ),

        'phone' => array(
          'type' => 'tel',
          'placeholder' => 'Телефон',
        ),


        'sex' => array(
          'type' => 'radiolist',
          'layout' => '<div class="form-row"><div class="form-field"><div class="form__group"><div class="form__group-label">Пол</div><div class="form-row">{input}</div>{error}<div class="form-field-hint">{hint}</div></div></div>',
          'items' => [
            'male' => 'Мужской',
            'female' => 'Женский'
          ],
          'container' => false,
          'separator' => '',
          'template' => '<div class="radio-input">{beginLabel}{input}{labelTitle}{endLabel}</div>',
          'labelOptions' => ['class' => 'radio js-radio']
        ),

        // 'not_send_notification' => array(
        //   'layout' => '<div class="form-row"><div class="form-label"></div><div class="form-field"><label class="checkbox js-checkbox">{input} {label}</label>{hint}{error}</div></div>',
        //   'type' => 'checkbox',
        // ),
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
