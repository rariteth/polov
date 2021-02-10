<?php

namespace argilla\modules\project;

use argilla\modules\project\controllers\BProjectController;
use argilla\modules\project\controllers\ProjectController;
use Yii, BModule;

Yii::import('backend.components.BModule');

class ProjectModule extends BModule
{
  public $name = 'Проекты';

  public $defaultController = BProjectController::class;

  public $showInMenu = true;

  public $controllerNamespace = 'argilla\modules\project\controllers';

  public $frontendControllerMap = [
    'project' => ProjectController::class
  ];

  public function getThumbsSettings()
  {
    return [
      'project' => [
        'origin' => [4500, 4500],
        'big' => [600, 600, 'crop' => true, 'jpegQuality' => 85],
        'pre' => [400, 400, 'crop' => true, 'jpegQuality' => 85],
      ],
    ];
  }

}