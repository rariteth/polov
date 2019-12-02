<?php

use argilla\components\url\interfaces\HasUrlInterface;
use argilla\components\url\interfaces\UrlInterface;
use argilla\components\url\Url;

/**
 * @property string  $id
 * @property integer $position
 * @property string  $url
 * @property string  $name
 * @property string  $notice
 * @property string  $filter_notice
 * @property integer $icon_frame
 * @property integer $show_collection_menu
 *
 * @property ProductSection $section
 * @property FActiveImage $image
 * @property FActiveImage $iconImage
 *
 * @method static ProductType model(string $class = __CLASS__)
 * @mixin AssociationBehavior
 * @mixin SingleImageBehavior
 * @mixin TagBehavior
 */
class ProductType extends SActiveRecord implements HasUrlInterface
{
  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF($alias.position=0, 99999, $alias.position), $alias.name",
    );
  }

  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product'),
      'iconBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product', 'imagePathProperty' => 'iconImage', 'imageNameProperty' => 'icon'),
      'relatedProductsBehavior' => array('class' => 'RelatedProductsBehavior'),
      'associationBehavior' => array('class' => 'AssociationBehavior'),
      'tag' => array('class' => 'backend.modules.tag.behaviors.TagBehavior', 'group' => 'product'),
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductTreeAssignment', 'src_id', 'condition' => 'src="type"'),
      'section' => array(self::HAS_ONE, 'ProductSection', 'dst_id', 'condition' => 'dst="section"', 'through' => 'assignment'),
    );
  }

  public function getUrl(bool $absolutely = false): UrlInterface
  {
    return new Url('product/type', ['type' => $this->url], $absolutely);
  }
}
