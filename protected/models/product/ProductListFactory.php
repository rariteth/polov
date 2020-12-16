<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\elasticSearch\common\ElasticProductList;

Yii::import('frontend.models.product.components.RelatedProductManager');

class ProductListFactory
{
  const PRODUCT_LIST_FETCH_DATA = 'productList.fetchData';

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
    //$productList = new ProductList($criteria, $sorting, $pagination, $filter);
    $productList = new ElasticProductList($criteria, $sorting, $pagination, $filter);
    $productList->autoloadOffers = true;

     $productList->sortingRange = [
      'default' => 'dump DESC, position ASC,  price DESC',
      'action_up' => 'dump DESC, faction DESC',
      'novelty_up' => 'dump DESC, novelty DESC',
      'popular_up' => 'dump DESC, position ASC, price DESC',
      'price_up' => 'dump DESC, price ASC',
      'price_down' => 'dump DESC, price DESC',
      'sale_down' => 'dump DESC, price_old DESC, price ASC',
      'name_up' => 'dump DESC, name ASC',
      'name_down' => 'dump DESC, name DESC',
    ];

    $this->fillSchemaRelatedData($productList, $isTable);

    return $productList;
  }

  /**
   * @param CDbCriteria $criteria
   * @param $sorting
   * @param $filter
   * @param $isTable
   * @param bool $pagination
   *
   * @return ProductList
   * @throws CException
   */
  public function createProductListLite(CDbCriteria $criteria, $sorting, $filter, $isTable, $pagination = true)
  {
    $productList = new ProductList($criteria, $sorting, $pagination, $filter);
    $this->fillSchemaRelatedData($productList, $isTable);

    return $productList;
  }

  /**
   * @param BaseList $productList
   * @param $isTable
   *
   * @throws CException
   */
  protected function fillSchemaRelatedData(ProductList $productList, $isTable)
  {
    $productList->assignmentFields = ['partition', 'section', 'type', 'category', 'collection'];
    $productList->relations = [];

    if( $isTable )
      $paramCondition = [$productList->getTablePrefix().'.section' => 1];
    else
      $paramCondition = [$productList->getTablePrefix().'.section_list' => 1];

    $productList->parametersCriteria->addColumnCondition($paramCondition, 'OR', 'OR');

    $productList->attachEventHandler('onAfterFetchData', [$this, 'setRelatedProductData']);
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
    $dataProvider = $event->sender;
    // Здесь подгуржем связанные данные

    Yii::app()->eventManager->trigger(self::PRODUCT_LIST_FETCH_DATA, $dataProvider);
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

  public function createOrderedProductListByIdList($idList)
  {
    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 't.id', $idList, SqlHelper::INT_TYPE);
    $criteria->order = "FIND_IN_SET(t.id, '".implode(',', $idList)."')";

    $productList = new ProductList($criteria, false, false);

    return $productList;
  }

}
