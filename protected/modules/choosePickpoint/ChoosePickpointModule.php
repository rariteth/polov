<?php

namespace argilla\modules\choosePickpoint;

use argilla\core\module\Module;

class ChoosePickpointModule extends Module
{
  public $frontendControllerMap = [
    'choosePickpoint' => ChoosePickpointController::class
  ];
}