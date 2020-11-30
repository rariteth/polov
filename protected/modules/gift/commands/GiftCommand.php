<?php

namespace argilla\modules\gift\commands;

use argilla\modules\gift\components\GiftManager;

class GiftCommand extends \CConsoleCommand
{
  public $defaultAction = 'updateHasGiftFlag';

  public function actionUpdateHasGiftFlag()
  {
    GiftManager::getInstance()->updateHasGiftFlag();
  }
}