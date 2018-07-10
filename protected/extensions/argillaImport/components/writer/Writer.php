<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.components.*');

class Writer extends AbstractWriter
{
  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  protected $legacyProducts;

  /**
   * @var ProductWriter
   */
  protected $productWriter;

  /**
   * @var ProductUpdater
   */
  protected $productUpdater;

  /**
   * @var ProductDeleter
   */
  protected $productDeleter;

  /**
   * @var WriterReport
   */
  protected $report;

  /**
   * @var RemainderWriter
   */
  protected $remainderWriter;

  /**
   * @var UrlMap
   */
  protected $urlMap;

  public function init()
  {
    $this->daoProduct = new DaoProduct();
    $this->productWriter = new ProductWriter($this->logger);
    $this->productWriter->setConfig($this->config);

    $this->productUpdater = new ProductUpdater($this->logger);
    $this->productUpdater->setConfig($this->config);

    $this->productDeleter = new ProductDeleter($this->logger);

    $this->remainderWriter = new RemainderWriter($this->logger);

    $this->report = new WriterReport($this->logger);
    $this->urlMap = new UrlMap();
  }

  protected function prepareData(array $data)
  {
    $this->setLegacyProduct($data);

    $this->productUpdater->setProductsIdList($this->createProductsIdList($this->legacyProducts));
    $this->productUpdater->loadLegacyData();

    // генерация урлов только для новых продуктов
    if( isset($this->urlMap) )
    {
      $this->urlMap->buildUrlMap($this->legacyProducts);
      $this->generateUrl($data);
    }

    return $data;
  }

  protected function generateUrl(&$data)
  {
    foreach($data as $index => $item)
    {
      if( !empty($item['product']['name']) )
      {
        $data[$index]['product']['url'] = $this->urlMap->generateUrlByName($item['product']['name']);
      }
    }
  }

  protected function writeItem(array $itemData)
  {
    $uniqueIndex = $itemData['product'][$this->config->getUniqueAttribute()];

    if( $oldProductData = Arr::get($this->legacyProducts, $uniqueIndex) )
    {
      if( Arr::cut($itemData['product'], 'delete') )
        $this->deleteProduct($oldProductData);
      else
        $this->updateProduct($itemData, $oldProductData);
    }
    else
    {
      $this->addProduct($itemData);
    }

    $this->refreshRemainders($itemData);
  }

  protected function addProduct($itemData)
  {
    $this->productWriter->addNewData($itemData);
    $this->report->increaseAddRecords();
  }

  protected function updateProduct($newData, $oldProductData)
  {
    $this->productUpdater->updateData($newData, $oldProductData);
    $this->report->increaseUpdateRecords();
  }

  protected function deleteProduct($oldProductData)
  {
    $this->productDeleter->deleteProductById($oldProductData['id']);
    $this->report->increaseDeleteRecords();
  }

  protected function setLegacyProduct(array $data)
  {
    $uniqueIndexList = array();
    foreach($data as $item)
      $uniqueIndexList[] = $item['product'][$this->config->getUniqueAttribute()];

    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->config->getUniqueAttribute(), $uniqueIndexList);

    $this->legacyProducts = Arr::indexBy($this->daoProduct->getProductsWithoutModifications($criteria), $this->config->getUniqueAttribute());
  }

  protected function refreshRemainders(array $itemData)
  {
    if( empty($itemData['remainders']) )
      return;

    $this->remainderWriter->setWarehouses($itemData['warehouses']);
    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }

  protected function createProductsIdList(array $productsList)
  {
    return array_keys(Arr::indexBy($productsList, 'id'));
  }

  public function report()
  {
    $this->remainderWriter->finish();
    $this->report->showReport();
  }
}