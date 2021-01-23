<?php

namespace argilla\modules\discount\commands;

use argilla\core\db\Transaction;
use argilla\elasticSearch\common\commands\ElasticSearchCommand;
use argilla\modules\discount\components\DiscountService;

class DiscountCommand extends \CConsoleCommand
{
  public $defaultAction = 'refresh';

  public function actionRefresh()
  {
    $discountService = new DiscountService();
    $discountService->refresh();
  }

  public function actionReset()
  {
    Transaction::getInstance()->beginTransaction();
    try
    {
      $discountService = new DiscountService();
      $discountService->resetDiscount();
      \Yii::app()->eventManager->trigger(ElasticSearchCommand::EVENT_NEED_INDEX_PRODUCTS_FACET);
      Transaction::getInstance()->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      Transaction::getInstance()->rollbackTransaction();
    }

  }
}