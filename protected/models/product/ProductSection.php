<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 *
 * @property integer $id
 * @property integer $position
 * @property string $name
 * @property string $url
 * @property string $img
 * @property string $notice
 * @property integer $visible
 *
 * @property ProductPartition $partition
 *
 * @method static ProductSection model(string $class = __CLASS__)
 *
 * @property FActiveImage $image
 * @mixin AssociationBehavior
 */
class ProductSection extends FActiveRecord
{
  const WINE_ID = 1;

  const CHAMPAGNE_ID = 3;

  const SETS_ID = 22;

  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product'),
      'associationBehavior' => array('class' => 'AssociationBehavior'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF($alias.position=0, 99999, $alias.position), name",
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductTreeAssignment', 'src_id', 'condition' => 'src="section"'),
      'partition' => array(self::HAS_ONE, 'ProductPartition', 'dst_id', 'condition' => 'dst="partition"', 'through' => 'assignment'),
    );
  }

  public function isSets()
  {
    return $this->id == static::SETS_ID;
  }
}