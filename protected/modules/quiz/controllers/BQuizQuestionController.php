<?php

namespace argilla\modules\quiz\controllers;

use argilla\modules\quiz\models\BQuizQuestion;

class BQuizQuestionController extends \BController
{
  public $showInMenu = false;

  public $name = 'Вопросы';

  public $modelClass = BQuizQuestion::class;
}