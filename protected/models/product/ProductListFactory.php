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
      'default' => 'archive ASC, dump DESC, position ASC,  price ASC',
      'popular_up' => 'archive ASC, dump DESC, position ASC, price ASC',
      'price_up' => 'archive ASC, dump DESC, price ASC',
      'price_down' => 'archive ASC, dump DESC, price DESC',
      'sale_down' => 'archive ASC, dump DESC, price_old DESC, price ASC',
      'name_up' => 'archive ASC, dump DESC, name ASC',
      'name_down' => 'archive ASC, dump DESC, name DESC',
    ];

    // Сортировка для эластика
    $productList->sortingRange = [];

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

}
