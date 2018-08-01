<?php
return array(
  //'class' => 'form two-columns-form profile-form',
  'class' => 'form one-column-form settings-form',

  'elements' => array(
    'login' => array('type' => 'text', 'placeholder' => 'Логин'),

    'email' => array('type' => 'text', 'placeholder' => 'E-mail'),

    'password' => array('type' => 'password', 'placeholder' => 'Пароль'),

    'confirmPassword' => array('type' => 'password', 'placeholder' => 'Подтверждение пароля'),

    'profile' => array(
      'type' => 'form',
      'layout' => "{title}\n{elements}\n{description}\n{buttons}\n",
      'elements' => array(
        'name' => array('type' => 'text', 'placeholder' => 'Имя'),

        'address' => array('type' => 'text', 'placeholder' => 'Адрес'),

        'phone' => array('type' => 'tel', 'placeholder' => 'Телефон'),

        'payment_notification_type' => array(
          'label' => 'Я хочу получать уведомления<br> о зачислении денежных средств',
          'layout' => '<div class="form-row"><div class="form-label">{label}</div>{input}{error}</div>',
          'type' => 'radiolist',
          'separator' => '',
          'items' => UserProfile::getPaymentNotificationTypeLabels(),
          'template' => '<div class="form-field"><div class="radio-item"><label class="radio js-radio">{input}{labelTitle}</label></div></div>',
        ),

        'delivery_notification_type' => array(
          'label' => 'Я хочу получать уведомления<br> об отгрузке товара',
          'layout' => '<div class="form-row"><div class="form-label">{label}</div>{input}{error}</div>',
          'type' => 'radiolist',
          'separator' => '',
          'items' => UserProfile::getDeliveryNotificationTypeLabels(),
          'template' => '<div class="form-field"><div class="radio-item"><label class="radio js-radio">{input}{labelTitle}</label></div></div>',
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