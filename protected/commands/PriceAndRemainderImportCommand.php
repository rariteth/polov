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
    $retailCrmBuffer = new Buffer(240);
    $retailCrmBuffer->setOnFullEventHandler(function($data) {
      if( empty($data) )
        return;
      $retailCrmApi = new \argilla\ext\retailCrm\components\api\RetailCrmApi();
      $retailCrmApi->updateRemainders($data);
    });

    $criteria = new CDbCriteria();
    $iterator = new ProductSqlIterator($criteria);

    foreach($iterator as $product)
    {
      $retailCrmBuffer->add($this->getRetailData($product));
    }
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

  private function getRetailData($product)
  {
    $offer = new RertailCrmStoreOffer();
    $offer->setExternalId($product['id']);
    //$offer->setXmlId($product['sync_id']);

    $warehouses = [
      'a7528717-c99e-11e1-b96d-1c6f65de1ed4' // Основной склад,
    ];

    foreach($warehouses as $warehouseId)
    {
      $store = new RertailCrmStoreRemainder();
      $store->setAvailable(0);
      $store->setCode($warehouseId);
      $offer->addStore($store);
    }

    return $offer;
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