<?php

namespace argilla\modules\quiz\controllers;

use argilla\modules\quiz\models\BQuizForm;
use BController;

class BQuizFormController extends BController
{
  public $showInMenu = true;

  public $position = 500;

  public $name = 'Опрос';

  public $modelClass = BQuizForm::class;
}