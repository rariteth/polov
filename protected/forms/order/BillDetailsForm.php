<?php
return [
  'type' => 'form',
  'layout' => "{elements}\n",
  'elements' => [
    'name' => ['type' => 'text', 'required' => true],
    'inn' => ['type' => 'text', 'required' => true],
    'kpp' => ['type' => 'text', 'required' => true],
    'legalAddress' => ['type' => 'text', 'required' => true],
    'address' => ['type' => 'text', 'required' => true],
    'bank' => ['type' => 'text', 'required' => true],
    'bik' => ['type' => 'text', 'required' => true],
    'account' => ['type' => 'text', 'required' => true],
    'corAccount' => ['type' => 'text', 'required' => true],
    'withNds' => [
      'type' => 'checkbox',
      'layout' => '<div class="form-row"><div class="form-field"><label class="checkbox js-checkbox">{input}с НДС</label>{error}</div></div>',
    ],
  ]
];