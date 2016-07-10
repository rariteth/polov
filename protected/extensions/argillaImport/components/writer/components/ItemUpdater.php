<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ItemUpdater extends AbstractLogClass
{
  /**
   * @var DaoProductBehavior $dao
   */
  protected $dao;

  /**
   * @var AbstractWriterConfig
   */
  protected $config;

  /**
   * @var ParameterWriter
   */
  protected $parameterWriter;

  protected $productsIdList;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;
    //$this->assignmentWriter->setAssignmentStructure($this->config->getAssignmentStructure());
  }

  public function setProductsIdList($productsIdList)
  {
    $this->productsIdList = $productsIdList;
  }

  public function loadLegacyData()
  {
    $this->parameterWriter->loadLegacyParameters($this->productsIdList);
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

    if( $parametersData = Arr::extract($newData, 'parameters') )
    {
      $this->updateParameters($productId, $parametersData, $assignmentsData);
    }
  }

  protected function updateParameters($productId, array $parametersData, $assignmentsData)
  {
    $this->parameterWriter->setAssignments($assignmentsData);
    $this->parameterWriter->updateParameters($productId, $parametersData);
  }

  protected function init()
  {
    $this->dao = new DaoProductBehavior();
    $this->dao->init();

    $this->parameterWriter = new ParameterWriter($this->logger);

    /*    $this->assignmentWriter = new AssignmentWriter($this->logger);
    $this->parameterWriter = new ParameterWriter($this->logger);
    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);*/
  }
}