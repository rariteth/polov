<?php

namespace argilla\modules\quiz;

use argilla\modules\quiz\controllers\BQuizFormController;
use argilla\modules\quiz\controllers\QuizController;
use Yii, BModule;
Yii::import('backend.components.BModule');

class QuizModule extends BModule
{
  public $enabled = true;

  public $name = 'Опрос';

  public $defaultController = BQuizFormController::class;

  public $controllerNamespace = 'argilla\modules\quiz\controllers';

  public $frontendControllerMap = [
    'quiz' => QuizController::class
  ];

}