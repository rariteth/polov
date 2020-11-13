<?php
namespace argilla\modules\offerGenerator;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\core\module\Module;

class OfferGeneratorModule extends Module implements UseConsoleCommand
{
  public $enabled = true;

  public $showInMenu = false;

  public function getConsoleCommandList()
  {
    return [
      'generateOffers' => ['class' => OfferGeneratorCommand::class]
    ];
  }
}