<?php
namespace argilla\modules\remainder\commands;

use argilla\modules\remainder\components\dumpStatus\OffersDumpManager;
use argilla\modules\remainder\components\dumpStatus\ProductsDumpManager;
use argilla\modules\remainder\RemainderConfig;
use CurrentTransaction;
use Yii, AbstractImportCommand;

Yii::import('frontend.commands.components.AbstractImportCommand');
Yii::import('share.components.product.ProductUpdateManager');
Yii::import('share.components.product.ProductSqlIterator');

class DumpUpdateCommand extends AbstractImportCommand
{
  public $logFileName = 'dump_update.log';


  public function init()
  {
    parent::init();

    $this->logger->showLog = true;
  }

  /**
   * Проставляет флаг наличия исходя из остатков
   */
  public function actionDumpUpdateByRemainders()
  {
    $this->logger->log('Обновление статуса остатков');

    if(RemainderConfig::getInstance()->remindersForOffers)
      $dumpManager = new OffersDumpManager();
    else
      $dumpManager = new ProductsDumpManager();

    $dumpManager->update();
  }

  /**
   * @throws \CException
   */
  public function actionSetRemainderToRetail()
  {
    $this->logger->log('Отправка остатков и цен в retailCRM');
    $this->logger->startTimer('remainders');

    $retailRemainders = new \argilla\modules\remainder\components\retailCrm\RetailCrmRemainder();
    $retailRemainders->disableUnknownWarehouses();
    $retailRemainders->setWarehouses();
    $retailRemainders->sendPricesAndReminders();

    $this->logger->log($this->logger->finishTimer('remainders', 'Отправка остатков завершена. Время работы команды: '));
  }

  public function actionAllUpdate()
  {
    $this->transaction->beginTransaction();

    try
    {
      $this->actionDumpUpdateByRemainders();
      $this->actionSetRemainderToRetail();
    }
    catch(\Exception $exception)
    {
      $this->transaction->rollbackTransaction();
    }

    $this->transaction->beginTransaction();
  }
}