<?php

return array(
  'class' => 'form one-column-form bookmarks-form',

  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>',

  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Имя получателя'
    ),

    'phone' => array(
      'type' => 'tel',
      'class' => 'inp js-autofocus-inp',
      'placeholder' => 'Телефон для связи*'
    ),

    'email' => array(
      'type' => 'text',
      'placeholder' => 'Email'
    ),

    'address' => array(
      'type' => 'text',
      'placeholder' => 'Город'
    ),

    'comment' => array(
      'type' => 'textarea',
      'placeholder' => 'Любая дополнительная информация, которую Вы готовы нам сообщить',
      'rows' => 3
    ),

    '<div class="form-hint">',
    'Нажимая кнопку Оформить заказ, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменное согласие на обработку своих персональных данных',
    '</div>'
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'label' => 'Отправить запрос по&nbsp;отмеченным артикулам менеджеру',
      'class' => 'submit-button',
    ),
  ),
);