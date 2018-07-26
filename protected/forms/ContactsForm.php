<?php
return array(
  'type' => 'form',
  'class' => 'form one-column-form feedback-form',
  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}</div></div>',

  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя',
    ),
    'contact' => array(
      'type' => 'text',
      'placeholder' => 'Телефон или E-mail',
    ),
    'content' => array(
      'type' => 'textarea',
      'placeholder' => 'Текст сообщения',
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type' => 'htmlButton',
      'class' => 'submit-button',
      'label' => 'Отправить'
    )
  ),
);