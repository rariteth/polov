<?php

use argilla\components\url\interfaces\HasUrlInterface;
use argilla\components\url\interfaces\UrlInterface;
use argilla\components\url\Url;

/**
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
class ProductSection extends SActiveRecord implements HasUrlInterface
{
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

  public function getUrl(bool $absolutely = false): UrlInterface
  {
    return new Url('product/section', ['section' => $this->url], $absolutely);
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductTreeAssignment', 'src_id', 'condition' => 'src="section"'),
      'partition' => array(self::HAS_ONE, 'ProductPartition', 'dst_id', 'condition' => 'dst="partition"', 'through' => 'assignment'),
    );
  }
}