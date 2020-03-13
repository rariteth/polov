<?php
namespace argilla\modules\sberbankPayment;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\core\module\Module;
use argilla\modules\sberbankPayment\commands\SberbankCommand;
use argilla\modules\sberbankPayment\controllers\SberbankPaymentController;

class SberbankPaymentModule extends Module implements UseConsoleCommand
{
  public $enabled = true;

  public $showInMenu = false;

  public $frontendControllerMap = [
    'sberbankPayment' => SberbankPaymentController::class
  ];

  public function getConsoleCommandList()
  {
    return [
      'sberbank' => ['class' => SberbankCommand::class]
    ];
  }
}