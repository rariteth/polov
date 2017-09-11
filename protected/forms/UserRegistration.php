<?php
return array(
  'class' => 'form two-columns-form registration-form',
  'description' => '<!--noindex--><br><p style="font-size: 10px; color: #999999;">Нажимая кнопку, Вы даете согласие на обработку персональных данных.<br>Данные используются для обратной связи и НЕ передаются третьим лицам.</p><!--/noindex-->',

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
        'phone' => array('type' => 'tel', 'placeholder' => 'Телефон')
       )
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlSubmit',
      'label' => 'Зарегистрироваться',
      'class' => 'submit-button'
    ),
  ),
);