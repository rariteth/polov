<?php

namespace argilla\modules\subscribe;

use argilla\core\module\Module;
use argilla\modules\subscribe\controllers\SubscribeController;

class SubscribeModule extends Module
{
  public $name = 'Подписка';

  public $enabled = true;

  public $frontendControllerMap = [
    'subscribe' => SubscribeController::class
  ];

}