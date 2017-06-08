<?php

return [
  'action' => '/blog/subscribe',
  'class' => 'form subscription-form',
  'layout' => "{elements}\n{buttons}\n",
  'elements' => [
    'email' => [
      'layout' => "<div class='row'>{input}{error}</div>",
      'type' => 'text',
      'class' => 'inp',
      'placeholder' => 'Ваш e-mail',
    ],
  ],
  'buttons' => [
    'submit' => [
      'type' => 'button',
      'class' => 'submit-btn',
      'value' => 'Подписаться на рассылку',
    ],
  ],
];