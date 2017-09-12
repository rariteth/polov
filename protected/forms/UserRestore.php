<?php
return [
  'class' => 'form two-columns-form restore-form m30',

  'elements' => [
    'email_or_phone' => ['type' => 'text', 'placeholder' => 'E-mail или мобильнй телефон']
  ],

  'buttons'  => [
    'submit' => [
      'type' => 'htmlButton',
      'label' => 'Восстановить',
      'class' => 'submit-button'
    ],
  ]
];

