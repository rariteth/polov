<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductUpdater extends AbstractLogClass
{
  /**
   * @var DaoProduct $dao
   */
  protected $dao;

  /**
   * @var AbstractWriterConfig
   */
  protected $config;

  /**
   * @var ParameterUpdater
   */
  protected $parameterUpdater;

  protected $productsIdList;

  /**
   * @var OfferUpdater
   */
  protected $offerUpdater;

  /**
   * @var AssignmentWriter
   */
  protected $assignmentWriter;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  /**
   * @param ProductWriterConfig $config
   */
  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;

    if( $config->getOfferWriterConfig() )
      $this->offerUpdater->setConfig($config->getOfferWriterConfig());

    $this->assignmentWriter->setAssignmentStructure($this->config->getAssignmentStructure());
  }

  public function setProductsIdList($productsIdList)
  {
    $this->productsIdList = $productsIdList;
  }

  public function loadLegacyData()
  {
    $this->parameterUpdater->loadLegacyParameters($this->productsIdList);
    $this->offerUpdater->loadLegacyOffers($this->productsIdList);
   }

  public function updateData($newData, $oldProductData)
  {
    $productId = $oldProductData['id'];
    $productData = Arr::get($newData, 'product');
    $updateProductData = Arr::extract($productData, $this->config->getAllowedUpdateAttributes());

    if( $updateProductData )
    {
      $this->dao->updateProduct($updateProductData, $productId);
    }

    $assignmentsData = Arr::extract($newData, 'assignments');
    $this->updateAssignments($productId, $assignmentsData);

    if( $parametersData = Arr::extract($newData, 'parameters') )
    {
      $this->updateParameters($productId, $parametersData, $assignmentsData);
    }

    if( $offersData = Arr::extract($newData, 'offers') )
      $this->updateOffers($productId, $offersData, $assignmentsData);
  }

  protected function updateParameters($productId, array $parametersData, $assignmentsData)
  {
    $this->parameterUpdater->setAssignments($assignmentsData);
    $this->parameterUpdater->updateParameters($productId, $parametersData);
  }

  protected function updateOffers($productId, array $offersData, $assignmentsData)
  {
    $this->offerUpdater->setAssignments($assignmentsData);
    $this->offerUpdater->update($productId, $offersData);
    //$this->offerUpdater->getOfferParameterWriter()->setAssignments($assignmentsData);
    //$this->offerUpdater->processOffers($productId, $offersData);
  }

  protected function updateAssignments($productId, $assignmentsData)
  {
    $this->assignmentWriter->updateAssignments($productId, $assignmentsData);
  }

  protected function init()
  {
    $this->dao = new DaoProduct();
    $this->parameterUpdater = new ParameterUpdater($this->logger);
    $this->offerUpdater = new OfferUpdater($this->logger);

    $this->assignmentWriter = new AssignmentWriter($this->logger);
    /*$this->parameterWriter = new ParameterWriter($this->logger);
    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);*/
  }
}