<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;

Yii::import('frontend.extensions.argillaImport.ImportManager');
Yii::import('frontend.extensions.importFrom1C.PriceAndRemainderImport');
Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.Buffer');
Yii::import('backend.components.dumpStatus.DumpStatusManager');

/**
 * Class PriceAndRemainderImportCommand
 */
class PriceAndRemainderImportCommand extends AbstractImportCommand
{
  public $logFileName = 'price_and_remainder_import.log';

  public $loggingEnvironmentsByError = true;

  public function actionUpdate($onlyChanged = 1)
  {
    $this->transaction->beginTransaction();
    try
    {
      $this->logger->startTimer(__CLASS__);

      $this->updatePriceAndRemainder(false);
      $this->updateDumpStatus();
      $this->setDataToRetailCrm();
      $this->reindex();

      $this->logger->log($this->logger->finishTimer(__CLASS__, 'Суммарное время выполнения: '), true);
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }
    $this->transaction->commitTransaction();
  }

  public function actionClearRemainders()
  {
    $retailRemainders = new \argilla\ext\retailCrm\Remainders();
    $retailRemainders->clearRemainders();
  }

  protected function setDataToRetailCrm()
  {
    $retailRemainders = new \argilla\ext\retailCrm\Remainders();
    $retailRemainders->setToRetail();
  }

  protected function updateDumpStatus()
  {
    $this->logger->log('Обновление статуса остатков');

    $dumpStatusManager = new DumpStatusManager();
    $dumpStatusManager->update();
  }

  protected function updatePriceAndRemainder($clear)
  {
    $import = new PriceAndRemainderImport();
    $import->logger = $this->logger;
    //$import->attachEventHandler('onFilesRemoved', [$this, 'removeAllowingFile']);

    if( $clear )
      $import->clear();

    $import->run();
  }

  private function reindex()
  {
    $this->logger->log('Индексация фильтров', true);

    Yii::import('backend.modules.product.components.facet.FacetIndexer');
    $facetIndexer = new FacetIndexer(10000);
    $facetIndexer->reindexByAttributes(null, ['price', 'dump']);

    $path = Yii::getPathOfAlias('frontend.config.production').'.php';
    if( file_exists($path) )
      touch($path);
  }
}