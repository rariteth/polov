<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class SearchController extends FController
{
  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'paginationBehavior' => array(
        'class' => 'PaginationBehavior',
        'pageSizeRange' => [24, 48, 96 /*PaginationBehavior::IAS => ['label' => 'Все', 'size' => 45]*/],
        'defaultIndex' => 1
      ),
    ));
  }

  public function actionIndex()
  {
    $query = Yii::app()->request->getParam('text', null);
    
    $this->breadcrumbs = array('Результаты поиска по запросу: '.CHtml::encode($query));
  
    //$dataSearch = $this->getDataElastic($query, 500);
    //$dataSearch = $this->getData($query);

    //Yii::app()->filter->changeStorageType('session');
    //$filter = Yii::app()->filter->createByGroups(['search'], 'search');
    $filter = Yii::app()->filter->createCommon();

    try
    {
      $criteria = $this->createElasticCriteria($query, 1000);
      $searchOrder = $criteria->order;
      $criteria->order = null;

      if( is_null($filter) )
      {
        ProductAssignment::model()->addAssignmentCondition($criteria);
      }

      $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, null, $filter, true);
      $dataProvider = $productList->getDataProvider();
      $dataProvider->criteria->order = $searchOrder;
    }
    catch(Exception $exception)
    {
      $dataProvider = new CArrayDataProvider([]);
    }

    $data = [
      'dataProvider' => $dataProvider,
      'filter' => $filter,
      'query' => CHtml::encode($query),
    ];

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('search', $data);
    }
    else
    {
      $this->render('search', $data);
    }
  }

  public function actionPredictive()
  {
    $query = Yii::app()->request->getPost('query');

    if( Yii::app()->request->isAjaxRequest && !empty($query) )
    {
      $dataSearch = $this->getDataElastic($query, 1000);
      $data = [
        'count' => $dataSearch->totalItemCount,
        'items' => []
      ];

      /** @var Product $product */
      foreach($dataSearch->getData() as $product)
      {
        $data['items'][] = array(
          'label' => $this->markKeyword($product->getHeader(), $query),//$this->createTemplate($product, $query),
          'value' => $product->name,
          'url' => $product->getUrl(),
          'price' => PriceHelper::price($product->getPrice()),
          'oldPrice' => PriceHelper::isNotEmpty($product->getPriceOld()) ?  PriceHelper::price($product->getPriceOld()) : null,
          'unit' => $product->unit ? ViewHelper::unit($product->unit) : '',
          'img' => $product->getImage()->pre,
        );
      }

      echo CJSON::encode($data);
    }
  }

  /**
   * @param null $query
   * @param int $limit
   *
   * @return static[]
   */
  public function getData($query = null, $limit = 2000)
  {
    if(empty($query))
      return null;
    
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $this->findProductIdsByQuery($query, $limit));
    //$criteria->order = 'dump DESC';
    $criteria->limit = $limit;

    //if( !empty($ids) )
      //$criteria->order .= ', FIELD(t.id,'.implode(',', $ids).')';
    
    $productList = new ProductList($criteria);
    $productList->pagination = new FPagination();
    $productList->pagination->validateCurrentPage = false;
    $productList->pagination->pageSize = 60;
    Product::model()->resetScope()->setDbCriteria($criteria);
    $dataProvider = $productList->getDataProvider();
    
    return $dataProvider;
  }
  
  private function createTemplate(Product $product, $query)
  {
    return $this->renderPartial('_popup_item', array(
      'name' => $this->markKeyword($product->getHeader(), $query),
      'price' => $product->getPrice(),
      'image' => $product->getImage() ? $product->getImage()->pre : null,
      'articul' => $this->markKeyword($product->getCode(), $query)
    ), true);
  }

  public function markKeyword($value, $query)
  {
    $value = preg_replace('/('.$query.')/ui', '<strong>$1</strong>', $value);

    return $value;
  }

  public function getDataElastic($query, $limit = 500)
  {
    $criteria = $this->createElasticCriteria($query, $limit);
    $productList = new ProductList($criteria);
    $productList->pagination = new FPagination();
    $productList->pagination->validateCurrentPage = false;
    $productList->pagination->pageSize = 60;
    Product::model()->resetScope()->setDbCriteria($criteria);

    $dataProvider = $productList->getDataProvider();

    return $dataProvider;
  }

  /**
   * @param $query
   * @param int $limit
   *
   * @return CDbCriteria
   */
  private function createElasticCriteria($query, $limit = 500)
  {
    $elastic = new  argilla\elasticSearch\search\SearchClient();
    $ids = $elastic->search($query, 0, $limit);

    if( empty($ids) )
      throw new RuntimeException('Ничего не найдено');


    $criteria = new CDbCriteria();
    $criteria->order = 't.dump DESC';
    $criteria->limit = $limit;
    $criteria->addInCondition('t.id', $ids);

    if( !empty($ids) )
      $criteria->order .= ', FIELD(t.id,'.implode(',', $ids).')';

    return $criteria;
  }

  private function createIndexTable()
  {
    if( !isset(Yii::app()->db->schema->tables[Yii::app()->db->tablePrefix.'product_search_index']) )
    {
      $command = Yii::app()->db->schema->commandBuilder->createSqlCommand(
        "CREATE VIEW {{product_search_index}} AS SELECT p.id, CAST(LOWER(CONCAT_WS(' ', r.name, c.name, l.name, p.articul)) AS CHAR) AS name  FROM {{product}} AS p
        JOIN {{product_assignment}} AS a ON p.id = a.product_id
        LEFT OUTER JOIN {{product_category}} AS c ON a.category_id = c.id
        LEFT OUTER JOIN {{product_collection}} AS l ON a.collection_id = l.id
        LEFT OUTER JOIN {{product_partition}} AS r ON a.partition_id = r.id
        WHERE p.visible = 1 AND a.visible = 1"
      );
      $command->execute();
    }
  }
  
  private function findProductIdsByQuery($query, $limit = 10)
  {
    $query = mb_strtolower(trim($query));
    //$query = strtr($query, ['-' => ' ', '.' => ' ', '/' => ' ', '\\' => ' ', ',' => ' ']);
    //$query = (preg_replace('# #', '%', trim($query)));
    
    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    //$criteria->addCondition("name LIKE '%$query%'");
    $criteria->addSearchCondition('name', $query);
    
    if( $limit )
      $criteria->limit = $limit;
    
    $this->createIndexTable();
    
    $command = Yii::app()->db->schema->commandBuilder->createFindCommand('{{product_search_index}}', $criteria);
    
    return $command->queryColumn();
  }
  
}