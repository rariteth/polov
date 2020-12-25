<?php
return [
  'review' => [
    'review/index',
    'pattern' => 'reviews/<page:\d+>',
    'defaultParams' => ['page' => 1]
  ],
  'reviewSubmit' => [
    'review/submit',
    'pattern' => 'reviews/submit',
  ],
];