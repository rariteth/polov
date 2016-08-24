<?php
/**
 * Class BCity
 * @property integer $id
 * @property string $name
 */
class BCity extends BActiveRecord
{
  public function tableName()
  {
    return '{{geoip_city}}';
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array('name' => 'Город'));
  }
}