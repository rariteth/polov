<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/*Yii::import('frontend.share.behaviors.*');
Yii::import('backend.components.dumpStatus.*');
Yii::import('frontend.extensions.importFrom1C.*');
Yii::import('frontend.share.helpers.ImportHelper');
Yii::import('frontend.share.components.product.*');*/


Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.ImportPriceAndRemainder');

/**
 * Class PriceAndRemainderImportCommand
 */
class PriceAndRemainderImportCommand extends AbstractImportCommand
{
  const MODE_CLEAR = 'clear';

  const MODE_REFRESH = 'refresh';

  public $logFileName = 'price_and_remainder_import.log';

  public $loggingEnvironmentsByError = true;

  public $allowingFile = 'f/1c_exchange/1c_prices/completed.txt';

  public function actionIndex($mode = self::MODE_REFRESH, $force = false)
  {
    //$this->checkMode($mode);

    //if( !$this->allowedStart() && !$force )
    //      return;

    $this->transaction->beginTransaction();
    try
    {
      $this->logger->startTimer(__CLASS__);

      $importManager = new ImportManager(new ImportPriceAndRemainder($this->logger));
      $importManager->run();

      /*    $clear = $mode == self::MODE_CLEAR;
      $this->updatePriceAndRemainder($clear);
      $this->updateDumpStatus();
      $this->updateProducts();
      $this->reindex();*/

      $this->logger->log($this->logger->finishTimer(__CLASS__, 'Суммарное время выполнения: '), true);
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }
    $this->transaction->commitTransaction();
  }

  protected function checkMode($mode)
  {
    $allowedModes = [self::MODE_REFRESH, self::MODE_CLEAR];
    if( !in_array($mode, $allowedModes) )
    {
      echo 'Ошибка. Доступные параметры mode: '.implode(', ', $allowedModes).PHP_EOL;
      Yii::app()->end(1);
    }
  }

  protected function updatePriceAndRemainder($clear)
  {
    $import = new PriceAndRemainderImport();
    $import->logger = $this->logger;
    $import->attachEventHandler('onFilesRemoved', [$this, 'removeAllowingFile']);

    if( $clear )
      $import->clear();

    $import->run();
  }

  protected function updateDumpStatus()
  {
    $this->logger->log('Обновление статуса остатков');

    $dumpStatusManager = new DumpStatusManager();
    $dumpStatusManager->update();
  }

  protected function updateProducts()
  {
    $this->logger->log('Обновление цен продуктов');

    $productUpdateManager = new ProductUpdateManager();
    $productSqlIterator = new ProductSqlIterator(new CDbCriteria());
    $productSqlIterator->attachEventHandler('onFetchData', function (CEvent $e) use ($productUpdateManager)
    {
      $productUpdateManager->updateByProductIsList($e->params['keys']);
    });

    $productSqlIterator->run();
  }

  protected function allowedStart()
  {
    $file = ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->allowingFile);

    if( file_exists($file) )
    {
      return true;
    }

    return false;
  }

  protected function removeAllowingFile(CEvent $event)
  {
    $file = ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->allowingFile);

    if( file_exists($file) )
    {
      ImportHelper::delete($file);
    }
  }

  private function reindex()
  {
    $this->logger->log('Индексация фильтров', true);

    $runner = new CConsoleCommandRunner();
    $runner->commands = array(
      'indexer' => array(
        'class' => 'frontend.commands.IndexerCommand',
      ),
    );

    ob_start();
    $runner->run(array('yiic', 'indexer', 'refresh'));

    return ob_get_clean();
  }
}