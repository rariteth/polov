<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.share.components.dao.DaoAssignment');
Yii::import('frontend.extensions.importPriceAndRemainder.PriceAndRemainderIterator');
Yii::import('frontend.extensions.importPriceAndRemainder.PriceAndRemainderIteratorWithFixData');

class ImportPriceAndRemainder
{
  public $updateOnlyChanged = true;

  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  public function __construct(FileLogManager $logger)
  {
    $this->logger = $logger;

    $this->retailCrmBuffer = new Buffer(240);
    $this->retailCrmBuffer->setOnFullEventHandler(function($data) {
      if( empty($data) )
        return;

      //$retailCrmApi = new \argilla\ext\retailCrm\components\api\RetailCrmApi();
      //$retailCrmApi->updateRemainders($data);
    });

    $this->daoProduct = new DaoProduct();
  }

  /**
  * @var ProductSqlIterator
  */
  protected $productIterator;

  /**
   * @var InterfaceAggregator
   */
  protected $aggregator;

  public function run()
  {
    $iterator = $this->createIterator();

    foreach($iterator as $data)
    {
      if( $this->updateOnlyChanged && !$data['changed'] )
        return;

      $this->write($data['product']);

      if( !empty($data['retailCrmOffer']) )
        $this->retailCrmBuffer->add($data['retailCrmOffer']);
    }
  }

  protected function write($product)
  {
    $this->daoProduct->updateProduct($product, Arr::get($product, 'id'));
  }

  protected function createIterator()
  {
    $criteria = new CDbCriteria();

    if( $this->updateOnlyChanged )
      $criteria->addCondition('sync_id != ""');

    //Исключаем винные сеты refs #43942
    $criteria->addNotInCondition('id', $this->getExceptionIdList());

    //$productSqlIterator = new PriceAndRemainderIterator($criteria, DaoProduct::PRODUCT_TABLE, 1000);
    $productSqlIterator = new PriceAndRemainderIteratorWithFixData($criteria, DaoProduct::PRODUCT_TABLE, 1000);

    return $productSqlIterator;
  }

  protected function getExceptionIdList()
  {
    $daoAssignment = new DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->compare('section_id', 22); // 22 - сеты refs #43942

    return array_keys(Arr::indexBy($daoAssignment->getAssignmentsRaw($criteria), 'product_id'));
  }
}