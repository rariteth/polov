<?php
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('frontend.share.components.SActiveRecord');

/**
 * @method static ProductPartition model(string $class = __CLASS__)
 *
 * @property string $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property string $content
 * @property integer $visible
 * @mixin AssociationBehavior
 */
class ProductPartition extends SActiveRecord
{
  const FLOOR_ID = 1;
  
  public function behaviors()
  {
    return array(
      'associationBehavior' => array('class' => AssociationBehavior::class),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => $alias.'.visible = 1',
    ];
  }

  /**
   * @return ProductSection[]
   */
  public function getSections()
  {
    $sectionIdList = CHtml::listData(ProductTreeAssignment::model()->findAllByAttributes(['dst' => 'partition', 'dst_id' => $this->id, 'src' => 'section']), 'src_id', 'src_id');

    return ProductSection::model()->findAllByPk($sectionIdList);
  }

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    $route = 'product/partition';
    $params = [
      'partition' => $this->url
    ];

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $params) : Yii::app()->createUrl($route, $params);
  }
}