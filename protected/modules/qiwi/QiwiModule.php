<?php
namespace argilla\modules\qiwi;

use argilla\core\module\Module;

class QiwiModule extends Module
{
  public $enabled = true;

  public $showInMenu = false;

  public $frontendControllerMap = [
    'qiwiPayment' => QiwiPaymentController::class
  ];
}