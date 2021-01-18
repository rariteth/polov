<?php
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
  * @property integer $main
 * @property integer $popular
 * @property integer $visible
 *
 * @property integer $position
 * @property string  $country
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
 */
class ProductCategory extends SActiveRecord
{
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product', 'types' => array('pre', 'big')),
      'imagePopularBehavior' => ['class' => 'SingleImageBehavior', 'path' => 'product', 'imageNameProperty' => 'img_popular', 'imagePathProperty' => 'imagePopular'],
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

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    $route = 'product/category';
    $params = [
      'category' => $this->url
    ];

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $params) : Yii::app()->createUrl($route, $params);
  }
}