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
 * @property integer $position_bikes
 * @property integer $position_equipment
 * @property integer $position_repair_parts
 * @property integer $position_accessories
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
class ProductCategory extends FActiveRecord
{
  /**
   * Поля из таблицы брендов, по которым происходит сортировка на страницах разных разделов
   */
  const FILTER_SORTED_KEYS = array(
    3 => 'position_bikes',
    5 => 'position_equipment',
    4 => 'position_accessories',
    6 => 'position_repair_parts',
    7 => 'position_cardio',
  );

  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product'),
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

  public function sorted($sectionId = 1)
  {
    $alias = $this->getTableAlias();

    if( $fieldName = Arr::get(self::FILTER_SORTED_KEYS, $sectionId) )
    {
      $this->getDbCriteria()->mergeWith(array(
        'order' => "IF($alias.{$fieldName}=0, 99999, $alias.{$fieldName}), $alias.name",
      ));
    }
    else
    {
      $this->getDbCriteria()->order = "$alias.name";
    }

    return $this;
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
}