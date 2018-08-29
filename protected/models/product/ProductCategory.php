<?php
Yii::import('frontend.models.product.components.StatisticService');

/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 *
 * @property string  $id
 * @property string  $url
 * @property string  $name
 * @property string  $img
 * @property string  $img_popular
 * @property string  $notice
 * @property string  $brag
 * @property integer $main
 * @property integer $popular
 * @property integer $visible
 *
 * @property integer $position
 * @property integer $position_bikes
 * @property integer $position_equipment
 * @property integer $position_repair_parts
 * @property integer $position_accessories
 * @property integer Sshow_cheaper
 *
 * @property FActiveImage $image
 * @property FActiveImage $imagePopular
 * @property ProductCollection[] $collections
 *
 * @method static ProductCategory model(string $class = __CLASS__)
 * @method ProductCategory visible()
 * @method ProductCategory main()
 * @method ProductCategory popular()
 * @method ProductCategory byName()
 *
 * @mixin FacetAliasBehavior
 */
class ProductCategory extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product', 'useDefaultImage' => true),
      'imagePopularBehavior' => ['class' => 'SingleImageBehavior', 'path' => 'product', 'imageNameProperty' => 'img_popular', 'imagePathProperty' => 'imagePopular'],
      'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'variantAttribute' => 'id',]
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF($alias.position=0, 99999, $alias.position), $alias.name",
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias();

    return array(
      'visible' => array(
        'condition' => $alias.'.visible=1',
      ),
      'main' => array(
        'condition' => $alias.'.main=1',
        'limit' => 20,
      ),
      'popular' => [
        'condition' => $alias.'.popular=1',
      ],
      'byName' => [
        'order' => $alias.'.name',
      ]
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_MANY, 'ProductTreeAssignment', 'dst_id', 'condition' => 'dst = "category"'),
      'collections' => array(self::HAS_MANY, 'ProductCollection', array('src_id' => 'id'), 'through' => 'assignment', 'condition' => 'src = "collection"'),
    );
  }

  /**
   * @param bool $absolute
   * @param int|ProductPartition $partitionId
   *
   * @return string
   */
  public function getUrl($absolute = false, $partitionId = 'auto')
  {
      $route = 'product/partition';

      if ($partitionId instanceof ProductPartition)
      {
          $actionParams = ['partition' => $partitionId->url];
      }
      else
      {
          if ('auto' === $partitionId)
              $partitionId = (int) StatisticService::getInstance()->getCollectionMainPartition($this->id);

          if ((int) $partitionId <= 0)
              $partitionId = ProductPartition::OBOI_ID;

          $actionParams = ['partition' => ProductPartition::findUrlById($partitionId)];
      }

      $url = $absolute ? Yii::app()->createAbsoluteUrl($route, $actionParams) : Yii::app()->createUrl($route, $actionParams);

      $filterParams = [
          $this->getParameter() => $this->getFacetAlias(),
      ];

      $request = Yii::app()->request;
      if ($request instanceof FilterHttpRequest)
      {
          /** @var FilterHttpRequest $request */
          $url = $request->getFilterUrl($filterParams, $url);
      }

      return $url;

      /*
    $route = 'product/category';
    $data = ['category' => $this->url];

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
      */
  }

  public function sortByLetters(array $categories)
  {
    $result = array();
    usort($categories, function($a, $b){
      return strcmp($a->name, $b->name);
    });

    foreach($categories as $category)
      Arr::push($result, mb_substr($category->name, 0, 1), $category);

    return $result;
  }
}