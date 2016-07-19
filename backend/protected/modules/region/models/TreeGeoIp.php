<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class TreeGeoIp extends BActiveRecord
{
  public $country_id;
  public $federal_district_id;
  public $region_id;
  public $city_id;

  public function getDbConnection()
  {
    return Yii::app()->dbGeoIp;
  }

  public function tableName()
  {
    return 'cities';
  }

  public function scopes()
  {
    return array(
      'sort' => array(
        'order' => 'country ASC, okrug ASC, oblast ASC, city ASC',
      )
    );
  }

  public function afterFind()
  {
    parent::afterFind();

    $this->country_id = $this->country;
    $this->federal_district_id = md5($this->okrug);
    $this->region_id = md5($this->oblast);
  }

  public function beforeSave()
  {
    return false;
  }

  public function createTree($visibleItems)
  {
    $tree = array();
    $data = $this->sort()->findAll();
    $names = $this->getNames();

    foreach($data as $value)
      if( $value->country !== 'UNK' ) //todo: Изменить это условие когда Федя поправит базу
        $this->createNode($value, $names, $tree, $visibleItems);

    return $tree;
  }

  public function getTreeActionsItems()
  {
    return array();
  }

  private function getNames()
  {
    $countryList = array();
    $federalDistrictList = array();
    $regionList = array();
    $cityList = array();

    $data = Country::model()->findAll();
    foreach($data as $value)
      $countryList[$value->id] = array(
        'id' => $value->id,
        'name' => $value->name
      );

    $data = FederalDistrict::model()->findAll();
    foreach($data as $value)
      $federalDistrictList[$value->id] = array(
        'id' => $value->id,
        'name' => $value->name
      );

    $data = Region::model()->findAll();
    foreach($data as $value)
      $regionList[$value->id] = array(
        'id' => $value->id,
        'name' => $value->name
      );

    $data = City::model()->findAll();
    foreach($data as $value)
      $cityList[$value->id] = array(
        'id' => $value->id,
        'name' => $value->name
      );

    return array(
      'country' => $countryList,
      'federalDistrict' => $federalDistrictList,
      'region' => $regionList,
      'city' => $cityList
    );
  }

  private function addName($modelName, $params = array())
  {
    $model = new $modelName;

    if( !$model->findByPk($params['id']) )
    {
      foreach($params as $property => $value)
        $model->{$property} = $value;

      $model->save();
    }

    return $params['name'];
  }

  private function createNode($value, $names, &$tree, $visibleItems)
  {
    $countryId = $value->country;
    $federalDistrictId = md5($value->okrug);
    $regionId = md5($value->oblast);
    $cityId = $value->id;

    $country = $names['country'][$countryId]['name'];
    $federalDistrict = isset($names['federalDistrict'][$federalDistrictId]) ? $names['federalDistrict'][$federalDistrictId]['name'] : $this->addName('FederalDistrict', array('id' => $federalDistrictId, 'name' => $value->okrug));
    $region = isset($names['region'][$regionId]) ? $names['region'][$regionId]['name'] : $this->addName('Region', array('id' => $regionId, 'name' => $value->oblast));
    $city = isset($names['city'][$cityId]['name']) ? $names['city'][$cityId]['name'] : $this->addName('City', array('id' => $cityId, 'name' => $value->city));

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
        'htmlOptions' => array('class' => 'file'.(empty($visibleItems[$cityId]) ? ' disabled' : ''))
      );
  }
}
?>