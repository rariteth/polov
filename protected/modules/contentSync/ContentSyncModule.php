<?php
namespace argilla\modules\contentSync;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\core\module\Module;

class ContentSyncModule extends Module implements UseConsoleCommand
{
  public $enabled = true;

  public function getConsoleCommandList()
  {
    return [
      'contentSync' => ['class' => ContentSyncCommand::class]
    ];
  }
}