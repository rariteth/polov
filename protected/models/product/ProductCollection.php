<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 *
 * @method static ProductCollection model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string  $name
 * @property string  $url
 * @property string  $img
 * @property FSingleImage $image
 * @property string  $notice
 * @property integer $visible
 * @property string $delivery_time
 * @property integer $dump
 * @property integer $discontinued
 * @property integer $without_products
 * @property integer $hide_prices
 *
 * @property ProductType $type
 * @property ProductCategory $category
 */
class ProductCollection extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'collection', 'useDefaultImage' => true, 'types' => ['pre', 'fit']),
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

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductTreeAssignment', 'src_id', 'condition' => 'src="collection"'),
      'type' => array(self::HAS_ONE, 'ProductType', 'dst_id', 'condition' => 'dst="type"', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', 'dst_id', 'condition' => 'dst="category"', 'through' => 'assignment',),
    );
  }

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    $route = 'product/collectionCategory';
    $data = ['collection' => $this->url, 'category' => $this->category->url];

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
  }

  public function isShowUrl()
  {
    return !$this->without_products && $this->isAvailable();
  }

  public function isAvailable()
  {
    return !$this->discontinued;
  }
}