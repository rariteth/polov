<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class City extends BActiveRecord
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