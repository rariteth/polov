<?php
namespace argilla\modules\yandexYml;

use argilla\core\module\interfaces\UseConsoleCommand;

class YandexYmlModule extends \argilla\core\module\Module implements UseConsoleCommand
{
  public $enabled = true;

  public $frontendControllerMap = [
    'yandexYml' => \argilla\modules\yandexYml\controllers\YandexYmlController::class
  ];

  public function getConsoleCommandList()
  {
    return [
      'yml' => ['class' => \argilla\catalog\yml\YmlCommand::class]
    ];
  }
}