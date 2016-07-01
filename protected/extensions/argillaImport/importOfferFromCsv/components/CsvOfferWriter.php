<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvOfferWriter extends Writer
{
  /**
   * @var OfferWriter
   */
  protected $offerWriter;

  /**
   * @var OfferParameterWriter
   */
  protected $offerParameterWriter;

  public function init()
  {
    $this->productDaoBehavior = new DaoProductBehavior();
    $this->productDaoBehavior->init();

    $this->itemWriter = new ItemWriter($this->logger);
    $this->itemWriter->setConfig($this->config);

    $this->itemUpdater = new ItemUpdater($this->logger);
    $this->itemUpdater->setConfig($this->config);

    $this->report = new WriterReport($this->logger);

    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }

  protected function prepareData(array $data)
  {
    $uniqueIndexList = array();
    foreach($data as $item)
      $uniqueIndexList[] = $item['product'][$this->config->getUniqueAttribute()];

    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->config->getUniqueAttribute(), $uniqueIndexList);

    $this->legacyProducts = Arr::indexBy($this->productDaoBehavior->getProductsWithoutModifications($criteria), $this->config->getUniqueAttribute());

    return $data;
  }

  protected function addProduct($itemData)
  {
  }

  protected function updateProduct($newData, $oldProductData)
  {
    $this->offerWriter->addOffers($oldProductData['id'], $newData['offers']);

    //$this->itemUpdater->updateData($newData, $oldProductData);
    //$this->report->increaseUpdateRecords();
  }
}