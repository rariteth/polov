<?php
/**
 * @method static Feature model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string $image
 * @property string $name
 * @property string $notice
 */
class Feature extends SActiveRecord
{
  const GIFT_ID = 1;
  
  public function tableName()
  {
    return '{{product_feature}}';
  }

  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product/feature'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'order' => "IF({$alias}.position=0, 999999999, {$alias}.position), {$alias}.id",
    );
  }

  public function getValue()
  {
    return $this->name.(!empty($this->notice) ? ': '.$this->notice : '');
  }
}