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
  public $logFileName = 'price_and_remainder_import.log';

  public $loggingEnvironmentsByError = true;

  public function actionIndex()
  {
    $this->transaction->beginTransaction();
    try
    {
      $this->logger->startTimer(__CLASS__);

      /*$offer = new \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer();
      $offer->setXmlId("470");

      $store = new \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder();
      $store->setAvailable(1);
      $store->setCode(1);
      $store->setPurchasePrice(700);
      $offer->addStore($store);

      $retailCrmApi = new \argilla\ext\retailCrm\components\api\RetailCrmApi();
      $retailCrmApi->updateRemainders([$offer]);*/

      $importManager = new ImportManager(new ImportPriceAndRemainder($this->logger));
      $importManager->run();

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