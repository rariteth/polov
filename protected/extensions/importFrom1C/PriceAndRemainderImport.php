<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.ImportHelper');
Yii::import('frontend.share.components.dao.DaoWarehouse');
Yii::import('frontend.extensions.importFrom1C.components.fileProcessor.*');
Yii::import('frontend.extensions.importFrom1C.components.DataManager');
Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.argillaImport.importFromFromTempTable.*');
Yii::import('frontend.extensions.argillaImport.importFromFromTempTable.config.*');

class PriceAndRemainderImport extends CComponent
{
  /**
   * @var FileLogManager
   */
  public $logger;

  public function clear()
  {
    $this->logger->log('Очистка таблицы с отстатками');

    $dao = new DaoWarehouse();
    $dao->deleteRemainders([]);
  }

  public function run()
  {
    Utils::longLife(60);

    try
    {
      $this->logger->startTimer(__CLASS__);
      $this->logger->log('Начало импорта цен и остатков');

      $this->prepareTemporaryDB();
      $this->readXmlData();
      $this->importToArgilla();

      $this->logger->log($this->logger->finishTimer(__CLASS__, 'Время импорта: '));
    }
    catch(WarningException $e)
    {
      $this->logger->warning($e->getMessage());
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
      throw $e;
    }
  }

  public function onFilesRemoved($event)
  {
    $this->raiseEvent('onFilesRemoved', $event);
  }

  protected function prepareTemporaryDB()
  {
    Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');

    $this->logger->log('Подготовка временых таблиц');
    $dbManager = new TemporaryDbManager();
    $dbManager->clearTable();
    $dbManager->createTable();
  }

  protected function readXmlData()
  {
    $this->logger->log('Начало обработки xml данных');
    $fileProcessor = new FilesProcessor($this->logger);
    $fileProcessor->path = 'f/1c_exchange/1c_prices';
    $fileProcessor->workDir = 'f/import_from_1c/price_temp';
    $fileProcessor->backupPath = 'f/import_from_1c/price_backup';
    $fileProcessor->attachEventHandler('onFilesRemoved', [$this, 'onFilesRemoved']);
    $fileProcessor->process();


    $this->logger->log('Завершение обработка xml данных', true, true);
  }

  protected function importToArgilla()
  {
    Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.ImportPriceAndRemainder');

    $importManager = new ImportManager(new ImportPriceAndRemainder($this->logger));
    $importManager->run();
  }


}