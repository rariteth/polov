<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class FederalDistrict extends BActiveRecord
{
  public function tableName()
  {
    return '{{geoip_federal_district}}';
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array('name' => 'Федеральный округ'));
  }
}
?>