<?php

$layout = '<div class="form-row"><div class="form-field">{input}{hint}{error}</div></div>';

return [
  'class' => 'form one-column-form restore-form',

  'elements' => [
    'email_or_phone' => [
      'type' => 'text',
      'placeholder' => 'E-mail или мобильнй телефон',
      'layout' => $layout
    ]
  ],

  'buttons'  => [
    'submit' => [
      'type' => 'htmlButton',
      'label' => 'Восстановить',
      'class' => 'submit-button'
    ],
  ]
];

