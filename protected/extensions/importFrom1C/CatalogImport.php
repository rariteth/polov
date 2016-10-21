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
class CatalogImport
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

      $this->prepareDB();
      $this->readXmlData();
      //$this->createArgillaData();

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
    $fileProcessor->path = 'f/1c_exchange/1c_catalog';
    $fileProcessor->workDir = 'f/import_from_1c/catalog_temp';
    $fileProcessor->backupPath = 'f/import_from_1c/catalog_backup';
    $fileProcessor->process();
    $this->logger->log('Завершение обработка xml данных', true, true);
  }

  protected function createArgillaData()
  {
    $importManager = new ImportManager(new ImportFromTempTable($this->logger));
    $importManager->run();
  }
}