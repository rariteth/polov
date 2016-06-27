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

  public function updateData($newData, $oldProductData)
  {
    $productData = Arr::get($newData, 'product');
    $updateProductData = Arr::extract($productData, $this->config->getAllowedUpdateAttributes());

    if( $updateProductData )
    {
      $this->dao->updateProduct($updateProductData, $oldProductData['id']);
    }
  }

  protected function init()
  {
    $this->dao = new DaoProductBehavior();
    $this->dao->init();

    /*    $this->assignmentWriter = new AssignmentWriter($this->logger);
    $this->parameterWriter = new ParameterWriter($this->logger);
    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);*/
  }
}