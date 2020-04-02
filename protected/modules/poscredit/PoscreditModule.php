<?php
namespace argilla\modules\poscredit;

use argilla\core\module\Module;
use argilla\modules\poscredit\controllers\PoscreditController;

class PoscreditModule extends Module
{
  public $enabled = true;

  public $showInMenu = false;

  public $frontendControllerMap = [
    'poscredit' => PoscreditController::class
  ];
}