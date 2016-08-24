<?php
/**
 * Class BCountry
 * @property integer $id
 * @property string $name
 */
class BCountry extends BActiveRecord
{
  public function tableName()
  {
    return '{{geoip_country}}';
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array('name' => 'Страна'));
  }
}