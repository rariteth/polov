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
   * @param $filter
   * @param $isTable
   * @param bool $pagination
   *
   * @return ProductList
   */
  public function createProductListForProductController(CDbCriteria $criteria, $sorting, $filter, $isTable, $pagination = true)
  {
    $productList = new ProductList($criteria, $sorting, $pagination, $filter);
    $productList->sortingRange = [
      'default' => 'IF(dump=0, 1, 0), IF(position=0, 1, 0), position ASC, margin DESC, amount_main DESC, amount_other DESC',
      'popular_up' => 'IF(dump=0, 1, 0), IF(position=0, 1, 0), position ASC, margin DESC, amount_main DESC, amount_other DESC',
      'price_up' => 'IF(dump=0, 1, 0), IF(price=0, 1, 0), price ASC, margin DESC, amount_main DESC, amount_other DESC',
      'price_down' => 'IF(dump=0, 1, 0), IF(price=0, 1, 0), price DESC, margin DESC, amount_main DESC, amount_other DESC',
      'name_up' => 'name ASC',
      'name_down' => 'name DESC',
      'available_up' => 'amount_main DESC, amount_other DESC',
      'available_down' => 'amount_main ASC, amount_other ASC',
    ];
    $productList->assignmentFields = ['section', 'type', 'category', 'year', 'country', 'region', 'district'];
    $productList->relations = ['volume'];

    if( $isTable )
      $paramCondition = [$productList->getTablePrefix().'.section' => 1];
    else
      $paramCondition = [$productList->getTablePrefix().'.section_list' => 1];

    $productList->parametersCriteria->addColumnCondition($paramCondition, 'OR', 'OR');

    $productList->attachEventHandler('onAfterFetchData', [$this, 'setRelatedProductData']);

    return $productList;
  }

  public function createWineOfDataDataProvider($limit, $sectionId = null)
  {
    /**
     * @var ProductSection $section
     */

    if( is_null($sectionId) )
    {
      $sectionId = ProductSection::WINE_ID;
      if( Yii::app()->controller instanceof ProductController )
      {
        if( $section = Yii::app()->controller->getCurrentSection() )
          $sectionId = $section->id;
      }
    }

    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionId);
    $criteria->compare('t.amount_main', '>0');
    $criteria->compare('t.dump', ProductDump::AVAILABLE);
    $criteria->limit = $limit;
    $criteria->compare('t.recommendable', 1);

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

    $this->initRelatedProductData($dataProvider);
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