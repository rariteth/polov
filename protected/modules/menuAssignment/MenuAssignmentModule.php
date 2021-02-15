<?php
namespace argilla\modules\menuAssignment;

use argilla\core\module\Module;
use argilla\modules\menuAssignment\controllers\MenuAssignmentController;

class MenuAssignmentModule extends Module
{
  public $name = 'Меню разделов';

  public $enabled = false;

  public $controllerMap = [
    'menuAssignment' => MenuAssignmentController::class
  ];
}