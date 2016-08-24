<?php
/**
 * Class BRegion
 * @property integer $id
 * @property string $name
 */
class BRegion extends BActiveRecord
{
  public function tableName()
  {
    return '{{geoip_region}}';
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array('name' => 'Область'));
  }
}