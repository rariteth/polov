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
      $this->clearDB();
      $this->prepareDB();
      $this->process();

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

    $dbManager = new TemporaryDbManager();
    $dbManager->createTable();
  }

  protected function process()
  {
    $fileProcessor = new FilesProcessor($this->logger);
    $fileProcessor->process();
  }

  protected function clearDB()
  {
    Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');

    $dbManager = new TemporaryDbManager();
    $dbManager->clearTable();
  }
}