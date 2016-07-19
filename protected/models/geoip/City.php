<?php
/**
 * User: tatarinov
 * Date: 17.11.12
 * @property string id
 * @property string name
 */
class City extends FActiveRecord
{
  public function tableName()
  {
    return '{{geoip_city}}';
  }

  public function defaultScope()
  {
    return array(
      'join' => 'JOIN {{geoip}} AS g ON g.id = t.id',
      'condition' => 'g.visible = 1',
      'order' => 'name'
    );
  }

  public function showDefault()
  {
    $this->getDbCriteria()->order = 'IF(t.id = '.Yii::app()->location->id.', 0, 1), name';
    $this->getDbCriteria()->addCondition('g.show_default = :show_default OR t.id = :id');
    $this->getDbCriteria()->params = Arr::mergeAssoc($this->getDbCriteria()->params, array(
      ':show_default' => 1,
      ':id' => Yii::app()->location->id
    ));

    return $this;
  }

  public function allDefault()
  {
    $this->getDbCriteria()->order = 'IF(t.id = '.Yii::app()->location->id.', 0, 1), name';

    return $this;
  }
}
?>