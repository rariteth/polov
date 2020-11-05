<?php

namespace argilla\modules\merlion;

use argilla\modules\merlion\controllers\BMerlionImportController;

class MerlionModule extends \argilla\core\module\Module implements \argilla\core\module\interfaces\UseConsoleCommand
{
  public $enabled = true;

  public $name = 'Merlion';

  public $controllerMap = [
    'merlionImport' => BMerlionImportController::class
  ];

  public function getConsoleCommandList()
  {
    return [
      'merlion' => ['class' => \argilla\modules\merlion\commands\MerlionCommand::class]
    ];
  }

}