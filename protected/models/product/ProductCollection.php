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
 * @property string  $notice
 * @property integer $visible
 *
 * @property ProductType $type
 */
class ProductCollection extends SActiveRecord
{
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
    );
  }
}