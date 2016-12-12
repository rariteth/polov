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

  protected $legacyAssignments;

  /**
   * @var DaoAssignment
   */
  protected $assignmentDao;

  public function init()
  {
    $this->daoProduct = new DaoProduct();
    $this->assignmentDao = new DaoAssignment();

    $this->productWriter = new ProductWriter($this->logger);
    $this->productWriter->setConfig($this->config);

    $this->productUpdater = new ProductUpdater($this->logger);
    $this->productUpdater->setConfig($this->config);

    $this->report = new WriterReport($this->logger);

    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerWriter->setConfig($this->config);
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }

  protected function prepareData(array $data)
  {
    $this->setLegacyProduct($data);

    /*  $productIdList = $this->createProductsIdList($this->legacyProducts);

    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $productIdList);
    $legacyAssignments = Arr::indexBy($this->assignmentDaoBehavior->getAssignmentsRaw($criteria), 'product_id');
    foreach($legacyAssignments as $assignment)
    {
      $assignment = new AssignmentContainer('partition_id');
      $assignment->setId($assignment['partition_id']);
    }*/
    //$this->legacyProducts
    //$this->legacyAssignments = array();

    return $data;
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

  protected function addProduct($itemData)
  {
  }

  protected function updateProduct($newData, $oldProductData)
  {
    $this->offerWriter->processOffers($oldProductData['id'], $newData['offers']);
  }

  public function report()
  {
    $this->report->showReport();
  }
}