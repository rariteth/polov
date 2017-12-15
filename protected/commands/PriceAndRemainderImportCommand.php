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
Yii::import('frontend.extensions.importPriceAndRemainder.ImportPriceAndRemainder');
Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.Buffer');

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

      $import = new ImportPriceAndRemainder($this->logger);
      $import->updateOnlyChanged = intval($onlyChanged);
      $import->run();

      //$this->reindex();

      $this->logger->log($this->logger->finishTimer(__CLASS__, 'Суммарное время выполнения: '), true);
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }
    $this->transaction->commitTransaction();

    try {
      $this->disableSetsOutOfStock();
    } catch (CException $e) {
      $this->logger->log($e->getMessage());
    }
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

  private function getRetailData($product)
  {
    $offer = new RertailCrmStoreOffer();
    $offer->setExternalId($product['id']);

    $warehouses = [
      1,
      2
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

  /**
   * @return bool
   * @throws CException
   */
  private function disableSetsOutOfStock()
  {
    $disabled = $this->getOutOfStockSets();
    if(!empty($disabled))
      $this->disableSets($disabled);

    $enabled = $this->getInStockSets();
    if(!empty($enabled))
      $this->enableSets($enabled);

    if(empty($disabled) && empty($enabled))
      return false;

    $this->notify($disabled, $enabled);
  }

  /**
   * Получаем список сетов у которых есть выключенные товары
   * @return array
   * @throws CException
   */
  private function getOutOfStockSets()
  {
    $sql = <<<SQL
    SELECT DISTINCT src_id
    FROM {{association}} AS association
    LEFT JOIN {{product}} AS p ON p.id = association.dst_id
    WHERE src = 'BProduct' AND src_id IN (
      # Выбираем список сетов отображаемых сейчас на сайте
      SELECT 
        pin.id
      FROM {{product}} AS pin
      LEFT JOIN {{product_assignment}} AS a ON a.product_id = pin.id 
      WHERE a.section_id = :section_id AND pin.visible = 1
    ) AND p.dump = 0;
SQL;
    return Yii::app()->db->createCommand($sql)->queryColumn([':section_id' => 22]);
  }

  /**
   * @return array Список сетов, которые имеют в своём составе товары только в наличии
   * @throws CException
   */
  private function getInStockSets()
  {
    $sql = <<<SQL
    SELECT src_id
    FROM {{association}} AS association
    LEFT JOIN {{product}} AS p ON p.id = association.dst_id
    WHERE src = 'BProduct' AND src_id IN (      
      SELECT 
        pin.id
      FROM {{product}} AS pin
      LEFT JOIN {{product_assignment}} AS a ON a.product_id = pin.id 
      WHERE a.section_id = :section_id AND pin.visible = 0 
    )
    GROUP BY src_id
    HAVING MIN(p.dump) != 0;
SQL;
    return Yii::app()->db->createCommand($sql)->queryColumn([':section_id' => 22]);
  }

  /**
   * @param $sets
   * @return int
   */
  private function disableSets($sets)
  {
    $command = Yii::app()->db->createCommand();
    return $command->update('{{product}}', ['visible' => 0], ['in', 'id', $sets]);
  }

  /**
   * @param $sets
   * @return int
   */
  private function enableSets($sets)
  {
    $command = Yii::app()->db->createCommand();
    return $command->update('{{product}}', ['visible' => 1], ['in', 'id', $sets]);
  }

  /**
   * @param array $disabled
   * @param array $enabled
   * @throws CException
   */
  private function notify($disabled = [], $enabled = [])
  {
    Yii::import('frontend.share.helpers.*');

    $disabled = array_map(function ($id) {
      return 'https://kupimvamvino.ru/backend/product/product/update/'.$id;
    }, $disabled);

    $enabled = array_map(function ($id) {
      return 'https://kupimvamvino.ru/backend/product/product/update/'.$id;
    }, $enabled);

    return Yii::app()->notification->send('OutOfStockSetBackend', ['disabled' => $disabled, 'enabled' => $enabled], null, 'backend');
  }
}