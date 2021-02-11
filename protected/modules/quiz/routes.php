<?php
return [
  'quiz' => array('quiz/index', 'pattern' => 'quiz/<url:[\w\-\/]+>', 'defaultParams' => array('url' => 'quiz')),
  'quizFindProducts' => array('quiz/findProducts', 'pattern' => 'quiz_products'),
];