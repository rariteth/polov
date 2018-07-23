<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.components.RelatedProductManager');

class ProductListFactory
{
  public static function getInstance()
  {
    return new static();
  }

  /**
   * @param CDbCriteria $criteria
   * @param $sorting
   * @param argilla\filter\components\Filter|null $filter
   * @param $isTable
   * @param bool $pagination
   *
   * @return ProductList
   * @throws CException
   */
  public function createProductListForProductController(CDbCriteria $criteria, $sorting, $filter, $isTable, $pagination = true)
  {
    $productList = new ProductList($criteria, $sorting, $pagination, $filter);
    $productList->sortingRange = [
      'default' => 'IF(position=0, 1, 0), position ASC, IF(dump=0, 1, 0), IF(dump=2, 1, 0), IF(price=0, 1, 0), price ASC',
      'popular_up' => 'IF(position=0, 1, 0), position ASC, IF(dump=0, 1, 0), IF(dump=2, 1, 0), IF(price=0, 1, 0), price ASC',
      'price_up' => 'IF(dump=0, 1, 0), IF(price=0, 1, 0), price ASC',
      'price_down' => 'IF(dump=0, 1, 0), IF(price=0, 1, 0), price DESC',
      'name_up' => 'name ASC',
      'name_down' => 'name DESC',
    ];
    $productList->assignmentFields = ['partition', 'country', 'category', 'collection'];
    $productList->relations = [];

    if( $isTable )
      $paramCondition = [$productList->getTablePrefix().'.section' => 1];
    else
      $paramCondition = [$productList->getTablePrefix().'.section_list' => 1];

    $productList->parametersCriteria->addColumnCondition($paramCondition, 'OR', 'OR');

    $productList->attachEventHandler('onAfterFetchData', [$this, 'setRelatedProductData']);

    if( Yii::app()->request instanceof FilterHttpRequest )
    {
      $productList->pagination = new FilterPagination();
    }

    return $productList;
  }

  public function createPartitionDataProvider($limit, $partitionId)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionId);
    $criteria->compare('t.dump', ProductDump::AVAILABLE);
    $criteria->compare('t.hit', 1);
    $criteria->limit = $limit;

    return $this->createProductListForProductController($criteria, false, false, true, false);
  }

  /**
   * @param CEvent $event
   */
  public function setRelatedProductData($event)
  {
    /**
     * @var ProductList $list
     * @var FActiveDataProvider $dataProvider
     */
    //$list = Arr::get($event->params, 'list');
    $dataProvider = $event->sender;

    $this->setSizes($dataProvider);
    //$this->initRelatedProductData($dataProvider);
  }

  /**
   * @param $idList
   *
   * @return ProductList
   */
  public function createProductListByIdList($idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $idList);

    $productList = new ProductList($criteria, false, false);
    return $productList;
  }

  protected function setSizes(CActiveDataProvider $dataProvider)
  {
    $productSize = new ProductSize();

    /**
     * @var Product $product
     */
    foreach($dataProvider->getData() as $product)
    {
      $product->setProductSize($productSize);
    }
  }

  protected function initRelatedProductData(CActiveDataProvider $dataProvider)
  {
    $relatedProductManager = new RelatedProductManager();

    $products = [];
    /**
     * @var Product[] $products
     */
    foreach($dataProvider->getData() as $product)
      $products[$product->id] = $product;

    $relatedProductManager->setVolumesByProducts($products);
  }
}