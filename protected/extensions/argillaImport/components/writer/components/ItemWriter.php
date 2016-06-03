<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ItemWriter extends AbstractLogClass
{
  /**
   * @var DaoProductBehavior
   */
  protected $dao;

  /**
   * @var AssignmentWriter
   */
  protected $assignmentWriter;

  /**
   * @var ParameterWriter
   */
  protected $parameterWriter;

  /**
   * @var OfferWriter
   */
  protected $offerWriter;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setAssignmentStructure(array $structure)
  {
    $this->assignmentWriter->setAssignmentStructure($structure);
  }

  public function addNewData($data)
  {
    $productId = $this->addProduct(Arr::extract($data, 'product'));

    if( $assignmentsData = Arr::extract($data, 'assignment') )
      $this->addAssignments($productId, $assignmentsData);

    if( $parametersData = Arr::extract($data, 'parameter') )
      $this->addParameters($productId, $parametersData);

    if( $offersData = Arr::extract($data, 'offers') )
      $this->addOffers($productId, $offersData);
  }

  protected function addProduct(array $productData)
  {
    $productId = $this->dao->insertProduct($productData);

    return $productId;
  }

  protected function addAssignments($productId, array $assignmentsData)
  {
    $this->assignmentWriter->addAssignments($productId, $assignmentsData);
  }

  protected function addParameters($productId, array $parametersData)
  {
    $this->parameterWriter->addParameters($productId, $parametersData);
  }

  protected function addOffers($productId, array $offersData)
  {
    $this->offerWriter->addOffers($productId, $offersData);
  }

  protected function init()
  {
    $this->dao = new DaoProductBehavior();
    $this->dao->init();
    $this->assignmentWriter = new AssignmentWriter($this->logger);
    $this->parameterWriter = new ParameterWriter($this->logger);
    $this->offerWriter = new OfferWriter($this->logger);
  }
}