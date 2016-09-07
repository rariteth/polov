<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.ImportHelper');
Yii::import('frontend.extensions.importFrom1C.components.fileProcessor.*');
Yii::import('frontend.extensions.importFrom1C.components.DataManager');
Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.argillaImport.importFromFromTempTable.*');
Yii::import('frontend.extensions.argillaImport.importFromFromTempTable.config.*');

Yii::import('frontend.extensions.argillaImport.importPriceAndRemainderFromTempTable.config.*');

class PriceAndRemainderImport
{
  /**
   * @var FileLogManager
   */
  public $logger;

  public function run()
  {
    Utils::longLife(60);

    try
    {
      $this->logger->startTimer(__CLASS__);
      $this->logger->log('Начало импорта цен и остатков');

      $this->prepareDB();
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

  protected function prepareDB()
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
    $fileProcessor->path = 'f/1c/price';
    $fileProcessor->backupPath = 'f/1c/price/backup';
    $fileProcessor->makeBackup = false;
    $fileProcessor->process();
    $this->logger->log('Завершение обработка xml данных', true, true);
  }

  protected function importToArgilla()
  {
    $importManager = new ImportManager(new ImportPriceAndRemainderFromTempTable($this->logger));
    $importManager->run();
  }
}