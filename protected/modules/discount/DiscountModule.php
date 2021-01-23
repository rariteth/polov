<?php

namespace argilla\modules\discount;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\modules\discount\commands\DiscountCommand;
use BModule;

class DiscountModule extends BModule implements UseConsoleCommand
{
  public $name = 'Скидки';

  public $controllerNamespace = 'argilla\modules\discount\controllers';

  public function getConsoleCommandList()
  {
    return [
      'discount' => ['class' => DiscountCommand::class]
    ];
  }
}