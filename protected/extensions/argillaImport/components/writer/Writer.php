<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Writer extends AbstractWriter
{
  /**
   * @var DaoProductBehavior
   */
  protected $productDaoBehavior;

  protected $legacyProducts;

  /**
   * @var ItemWriter
   */
  protected $itemWriter;

  /**
   * @var ItemUpdater
   */
  protected $itemUpdater;

  /**
   * @var WriterReport
   */
  protected $report;

  /**
   * @var RemainderWriter
   */
  protected $remainderWriter;

  public function init()
  {
    $this->productDaoBehavior = new DaoProductBehavior();
    $this->productDaoBehavior->init();

    $this->itemWriter = new ItemWriter($this->logger);
    $this->itemWriter->setConfig($this->config);

    $this->itemUpdater = new ItemUpdater($this->logger);
    $this->itemUpdater->setConfig($this->config);

    $this->remainderWriter = new RemainderWriter($this->logger);

    $this->report = new WriterReport($this->logger);
  }

  protected function prepareData(array $data)
  {
    $this->setLegacyProduct($data);

    $this->itemUpdater->setProductsIdList($this->createProductsIdList($this->legacyProducts));
    $this->itemUpdater->loadLegacyData();

    // генерация урлов только для новых продуктов
    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $uniqueIndex = $itemData['product'][$this->config->getUniqueAttribute()];

    if( $oldProductData = Arr::get($this->legacyProducts, $uniqueIndex) )
    {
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
    $this->itemWriter->addNewData($itemData);
    $this->report->increaseAddRecords();
  }

  protected function updateProduct($newData, $oldProductData)
  {
    $this->itemUpdater->updateData($newData, $oldProductData);
    $this->report->increaseUpdateRecords();
  }

  protected function setLegacyProduct(array $data)
  {
    $uniqueIndexList = array();
    foreach($data as $item)
      $uniqueIndexList[] = $item['product'][$this->config->getUniqueAttribute()];

    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->config->getUniqueAttribute(), $uniqueIndexList);

    $this->legacyProducts = Arr::indexBy($this->productDaoBehavior->getProductsWithoutModifications($criteria), $this->config->getUniqueAttribute());;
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