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
    $dataSearch = array();

    $this->breadcrumbs = array('Результаты поиска по запросу: '.$this->query);

    if( $this->query )
    {
      //$dataSearch = $this->getDataElastic(500);
      $dataSearch = $this->getData($this->query);
    }

    $this->render('search', array(
      'data' => $dataSearch,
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

      foreach($dataSearch as $product)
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
  public function getData($query = null, $limit = 500)
  {
    $query = mb_strtolower(trim($query));
    $query = strtr($query, ['-' => ' ', '.' => ' ', '/' => ' ', '\\' => ' ', ',' => ' ']);
    $query = (preg_replace('/(\s)/', '$1+', '+'.trim($query)));

    $command = Yii::app()->db->schema->commandBuilder->createSqlCommand(
      "SELECT product_id, MATCH (name) AGAINST (:query IN BOOLEAN MODE) AS score FROM {{fulltext_search}}
      WHERE MATCH (name) AGAINST (:query IN BOOLEAN MODE) > 0
      ORDER BY score DESC", array(':query' => $query));
    $ids = $command->queryColumn();

    $criteria = new CDbCriteria();
    $criteria->order = 'dump DESC';
    $criteria->limit = $limit;

    if( !empty($ids) )
      $criteria->order .= ', FIELD(t.id,'.implode(',', $ids).')';

    return Product::model()->visible()->findAllByPk($ids, $criteria);
  }

  private function createIndexTable()
  {
    if( !isset(Yii::app()->db->schema->tables[Yii::app()->db->tablePrefix.'product_search_index']) )
    {
      $command = Yii::app()->db->schema->commandBuilder->createSqlCommand(
        "CREATE VIEW {{product_search_index}} AS SELECT p.id, CAST(CONCAT_WS(' ', p.name, p.articul, t.name, c.name) AS CHAR) AS name  FROM {{product}} AS p
        JOIN {{product_assignment}} AS a ON p.id = a.product_id
        LEFT OUTER JOIN {{product_section}} AS s ON a.section_id = s.id
        LEFT OUTER JOIN {{product_category}} AS c ON a.category_id = c.id
        LEFT OUTER JOIN {{product_type}} AS t ON a.type_id = t.id"
      );
      $command->execute();
    }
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
    $elastic = new  argilla\elasticSearch\ElasticSearchProduct();
    $elastic->setIndex('search');

    $ids = $elastic->search($this->query, 0, $limit);

    $criteria = new CDbCriteria();
    $criteria->order = 'amount_main DESC, amount_other DESC';
    $criteria->limit = $limit;

    if( !empty($ids) )
      $criteria->order .= ', FIELD(t.id,'.implode(',', $ids).')';

    return Product::model()->visible()->findAllByPk($ids, $criteria);
  }
}