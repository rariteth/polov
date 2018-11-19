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
  public $query = null;

  public function actionIndex()
  {
    $this->query = Yii::app()->request->getParam('text', null);
    
    $this->breadcrumbs = array('Результаты поиска по запросу: '.$this->query);
  
    $dataSearch = $this->getDataElastic(500);
    //$dataSearch = $this->getData($this->query);

    $this->render('search', array(
      'dataProvider' => $dataSearch,
      'query' => CHtml::encode($this->query),
    ));
  }

  public function actionPredictive()
  {
    $this->query = Yii::app()->request->getPost('query');

    if( Yii::app()->request->isAjaxRequest && !empty($this->query) )
    {
      $dataSearch = $this->getData($this->query, 10);
      //$dataSearch = $this->getDataElastic(10);

      $data = array();

      foreach($dataSearch->getData() as $product)
      {
        $data[] = array(
          'label' => $this->createTemplate($product, $this->query),
          'value' => $product->name,
          'url' => $product->getUrl(),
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

  public function getDataElastic($limit = 500)
  {
    $elastic = new  argilla\elasticSearch\search\SearchClient();
    $ids = $elastic->search($this->query, 0, $limit);

    $criteria = new CDbCriteria();
    $criteria->order = 't.dump DESC';
    $criteria->limit = $limit;
    $criteria->addInCondition('t.id', $ids);

    if( !empty($ids) )
      $criteria->order .= ', FIELD(t.id,'.implode(',', $ids).')';

    $productList = new ProductList($criteria);
    $productList->pagination = new FPagination();
    $productList->pagination->validateCurrentPage = false;
    $productList->pagination->pageSize = 60;
    Product::model()->resetScope()->setDbCriteria($criteria);
    $dataProvider = $productList->getDataProvider();

    return $dataProvider;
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