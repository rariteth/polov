<?php
/**
 * User: tatarinov
 * Date: 01.11.12
 * @property integer $visible
 * @property integer $show_default
 */
class TreeData extends BActiveRecord
{
  const MOSCOW = 2097; //Москва

  public function tableName()
  {
    return '{{geoip}}';
  }

  public function rules()
  {
    return array(
      array('visible, show_default', 'safe')
    );
  }

  public function getVisibleItems()
  {
    $data = array();

    $items = $this->findAll('visible = 1');

    foreach($items as $value)
      $data[$value->id] = $value->id;

    return $data;
  }

  public function createTree()
  {
    $tree = array();
    $data = Yii::app()->db->createCommand()
      ->select('g.id,	g.country_id, g.federal_district_id, g.region_id, g.visible,
                co.name AS country, f.name AS federal_district, d.name AS region, c.name AS city')
      ->from('{{geoip}} g')
      ->join('{{geoip_country}} co', 'g.country_id = co.id')
      ->join('{{geoip_federal_district}} f', 'g.federal_district_id = f.id')
      ->join('{{geoip_region}} d', 'g.region_id = d.id')
      ->join('{{geoip_city}} c', 'g.id = c.id')
      ->order('country ASC, federal_district ASC, region ASC, city ASC')
      ->where('visible = 1')
      ->queryAll();

    foreach($data as $value)
      $this->createNode($value, $tree);

    return $tree;
  }

  public function getItem($id)
  {
    return Yii::app()->db->createCommand()
      ->select('g.id,	g.country_id, g.federal_district_id, g.region_id, g.visible,
                co.name AS country, f.name AS federal_district, d.name AS region, c.name AS city')
      ->from('{{geoip}} g')
      ->join('{{geoip_country}} co', 'g.country_id = co.id')
      ->join('{{geoip_federal_district}} f', 'g.federal_district_id = f.id')
      ->join('{{geoip_region}} d', 'g.region_id = d.id')
      ->join('{{geoip_city}} c', 'g.id = c.id')
      ->where('g.id = :id', array(':id' => $id))
      ->queryRow();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'show_default' => 'Показывать по умолчанию'
    ));
  }

  private function createNode($value, &$tree)
  {
    $countryId = $value['country_id'];
    $federalDistrictId = $value['federal_district_id'];
    $regionId = $value['region_id'];
    $cityId = $value['id'];

    $country = $value['country'];
    $federalDistrict = $value['federal_district'];
    $region = $value['region'];
    $city = $value['city'];

    if( !isset($tree[$countryId]) )
      $tree[$countryId] = array(
        'children' => array(),
        'text' => CHtml::link($country, '#'),
        'htmlOptions' => array('class' => 'folder')
      );

    if( !isset($tree[$countryId]['children'][$federalDistrictId]) )
      $tree[$countryId]['children'][$federalDistrictId] = array(
        'children' => array(),
        'text' => CHtml::link($federalDistrict, '#'),
        'htmlOptions' => array('class' => 'folder')
      );

    if( !isset($tree[$countryId]['children'][$federalDistrictId]['children'][$regionId]) )
      $tree[$countryId]['children'][$federalDistrictId]['children'][$regionId] = array(
        'children' => array(),
        'text' => CHtml::link($region, '#'),
        'htmlOptions' => array('class' => 'folder')
      );

    if( !isset($tree[$countryId]['children'][$federalDistrictId]['children'][$regionId]['children'][$cityId]) )
      $tree[$countryId]['children'][$federalDistrictId]['children'][$regionId]['children'][$cityId] = array(
        'id' => 'node_'.$cityId,
        'items' => array(),
        'text' => CHtml::link($city, Yii::app()->controller->createUrl('', array('id' => $cityId))),
        'htmlOptions' => array('class' => 'file')
      );
  }
}
?>