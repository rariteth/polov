<?php
return [
  'type' => 'form',
  'layout' => "{elements}\n",
  'elements' => [
    'name' => ['type' => 'text'],
    'inn' => ['type' => 'text'],
    'kpp' => ['type' => 'text'],
    'legalAddress' => ['type' => 'text'],
    'address' => ['type' => 'text'],
    'bank' => ['type' => 'text'],
    'bik' => ['type' => 'text'],
    'account' => ['type' => 'text'],
    'corAccount' => ['type' => 'text'],
    'withNds' => [
      'type' => 'checkbox',
      'layout' => '<div class="form-row"><div class="form-field"><label class="checkbox js-checkbox">{input}с НДС</label>{error}</div></div>',
    ],
  ]
];
