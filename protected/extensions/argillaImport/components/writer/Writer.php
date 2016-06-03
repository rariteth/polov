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

  public function init()
  {
    $this->productDaoBehavior = new DaoProductBehavior();
    $this->productDaoBehavior->init();
  }

  protected function prepareData(array $data)
  {
    $uniqueIndexList = array();
    foreach($data as $item)
      $uniqueIndexList[] = $item['product'][$this->config->getUniqueAttribute()];

    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->config->getUniqueAttribute(), $uniqueIndexList);

    $this->legacyProducts = Arr::indexBy($this->productDaoBehavior->getProductsWithoutModifications($criteria), $this->config->getUniqueAttribute());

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
  }

  protected function addProduct($itemData)
  {
    $itemWriter = new ItemWriter($this->logger);
    $itemWriter->setAssignmentStructure($this->config->getAssignmentStructure());
    $itemWriter->addNewData($itemData);
    //$newProductModel = ImportHelper::getModelWithoutBehaviors('BProduct', $this->importScenario);
    //$this->addProduct($newProductModel, $itemData);
  }

  protected function updateProduct($newData, $oldData)
  {
    $this->productDaoBehavior->updateProduct($newData['product'], $oldData['id']);
  }

  public function report()
  {
  }
}