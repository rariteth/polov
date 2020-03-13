<?php

namespace argilla\modules\jsBuilder;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\core\module\Module;
use argilla\modules\jsBuilder\commands\JsBuildCommand;

class JsBuilderModule extends Module implements UseConsoleCommand
{
  public function getConsoleCommandList()
  {
    return [
      'jsBuilder' => ['class' => JsBuildCommand::class]
    ];
  }
}