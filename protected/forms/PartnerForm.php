<?php

return array(
  'class' => 'form one-column-form partners-form',
  'elementsLayout' => '<div class="form-row"><div class="form-field">{input}{error}</div></div>',
  'elements' => array(
    'name' => array(
      'type' => 'text',
      'placeholder' => 'Имя'
    ),
    'phone' => array(
      'type' => 'tel',
      'placeholder' => 'Телефон'
    ),
    'email' => array(
      'type' => 'text',
      'placeholder' => 'Email'
    ),
    'comment' => array(
      'type' => 'textarea',
      'rows' => 4,
      'placeholder' => 'Комментарий'
    ),
  ),

  'buttons' => array(
    'submit' => array(
      'type'  => 'submit',
      'class' => 'submit-button',
      'value' => 'Отправить'
    ),
  ),
);
