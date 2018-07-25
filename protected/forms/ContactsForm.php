<?php
$itemLayout = '<div class="form-row"><div class="form-field">{input}</div></div>';

return array(
  'type' => 'form',
  'class' => 'form one-column-form feedback-form',

  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Ваше имя',
      'layout' => $itemLayout,
    ),
    'contact' => array(
      'type' => 'text',
      'placeholder' => 'Телефон или E-mail',
      'layout' => $itemLayout,
    ),
    'content' => array(
      'type' => 'textarea',
      'placeholder' => 'Текст сообщения',
      'layout' => $itemLayout,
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