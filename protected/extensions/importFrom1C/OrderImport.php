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
class OrderImport
{
  /**
   * @var FileLogManager
   */
  public $logger;

  public function run()
  {
    try
    {
      $this->logger->startTimer(__CLASS__);
      $this->logger->log('Начало импорта заказов');

      $this->readXmlData();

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

  protected function readXmlData()
  {
    $this->logger->log('Начало обработки xml данных');
    $fileProcessor = new FilesProcessor($this->logger);
    $fileProcessor->path = 'f/import_from_1c/catalog';
    $fileProcessor->workDir = 'f/import_from_1c/catalog_temp';
    $fileProcessor->backupPath = 'f/import_from_1c/catalog_backup';
    $fileProcessor->process();
    $this->logger->log('Завершение обработка xml данных', true, true);
  }
}