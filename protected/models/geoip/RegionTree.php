<?php
/**
 * User: tatarinov
 * Date: 01.11.12
 */
class RegionTree extends FActiveRecord
{
  public function tableName()
  {
    return '{{geoip}}';
  }

  public function defaultScope()
  {
    return array('condition' => 'visible = 1');
  }

  public function createTree()
  {
    $tree = array();

    foreach($tree->getData() as $value)
      $this->createNode($value, $tree);

    return $tree;
  }

  public function getItem($id)
  {
    return Yii::app()->db->createCommand()
      ->select('g.id,	g.country_id, g.federal_district_id, g.region_id, g.visible, g.show_default,
                co.name AS country, f.name AS federal_district, d.name AS region, c.name AS city')
      ->from('{{geoip}} g')
      ->join('{{geoip_country}} co', 'g.country_id = co.id')
      ->join('{{geoip_federal_district}} f', 'g.federal_district_id = f.id')
      ->join('{{geoip_region}} d', 'g.region_id = d.id')
      ->join('{{geoip_city}} c', 'g.id = c.id')
      ->where('g.id = :id', array(':id' => $id))
      ->queryRow();
  }

  private function getData()
  {
    $data = Yii::app()->db->createCommand()
      ->select('g.id,	g.country_id, g.federal_district_id, g.region_id, g.visible, g.show_default,
                co.name AS country, f.name AS federal_district, d.name AS region, c.name AS city')
      ->from('{{geoip}} g')
      ->join('{{geoip_country}} co', 'g.country_id = co.id')
      ->join('{{geoip_federal_district}} f', 'g.federal_district_id = f.id')
      ->join('{{geoip_region}} d', 'g.region_id = d.id')
      ->join('{{geoip_city}} c', 'g.id = c.id')
      ->order('country ASC, federal_district ASC, region ASC, city ASC')
      ->where('visible = 1')
      ->queryAll();

    return $data;
  }

  private function createNode($value, &$tree)
  {
    $regionId = $value['region_id'];
    $cityId = $value['id'];

    if( !isset($tree[$regionId]) )
      $tree[$regionId] = array(
        'id' => $value['region'] !== $value['city'] ? $regionId : $cityId,
        'children' => array(),
        'text' => $value['region'],
        'url' => Yii::app()->controller->createUrl('region/index'),
        'htmlOptions' => array('class' => 'folder')
      );

    if( !isset($tree[$regionId]['children'][$cityId]) && $value['region'] !== $value['city'] )
      $tree[$regionId]['children'][$cityId] = array(
        'id' => $cityId,
        'text' => $value['city'],
        'url' => Yii::app()->controller->createUrl('region/index'),
        'htmlOptions' => array('class' => 'file')
      );
  }
}
?>
