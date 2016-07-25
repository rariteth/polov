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
   * @var DaoAssignmentBehavior
   */
  protected $assignmentDaoBehavior;

  public function init()
  {
    $this->productDaoBehavior = new DaoProductBehavior();
    $this->productDaoBehavior->init();

    $this->assignmentDaoBehavior = new DaoAssignmentBehavior();
    $this->assignmentDaoBehavior->init();

    $this->itemWriter = new ItemWriter($this->logger);
    $this->itemWriter->setConfig($this->config);

    $this->itemUpdater = new ItemUpdater($this->logger);
    $this->itemUpdater->setConfig($this->config);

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


  protected function addProduct($itemData)
  {
  }

  protected function updateProduct($newData, $oldProductData)
  {
    $this->offerWriter->addOffers($oldProductData['id'], $newData['offers']);
    //$this->report->increaseUpdateRecords();
  }

  public function report()
  {
    $this->report->showReport();
  }
}