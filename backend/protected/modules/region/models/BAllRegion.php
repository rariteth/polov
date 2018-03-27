<?php
/**
 * Class BAllRegion
 * @method static BAllRegion model(string $class = __CLASS__)
 * @method BAllRegion sortByFederalDistrict()
 * @method BAllRegion sortByRegion()
 * @property integer $id
 * @property string $country
 * @property string $city
 * @property string $oblast
 * @property string $okrug
 * @property string $x
 * @property string $y
 * @property BAvailableRegion $availableCity
 * @property BCountry $countryModel
 */
class BAllRegion extends BAvailableRegion
{
  protected $availableCity;

  protected $enabled;

  protected $fields = [
    'cityName' => 'city',
    'regionName' => 'oblast',
    'federalDistrictName' => 'okrug',
    'countryName' => 'country',
  ];

  public function getDbConnection()
  {
    return Yii::app()->dbGeoIp;
  }

  public function tableName()
  {
    return 'cities';
  }

  public function defaultScope()
  {
    return [
      'order' => 'country ASC, okrug ASC, oblast ASC, city ASC',
    ];
  }

  public function scopes()
  {
    return [
      'sortByFederalDistrict' => ['order' => 'okrug ASC'],
      'sortByRegion' => ['order' => 'oblast ASC']
    ];
  }

  public function relations()
  {
    return [
      'availableCity' => [self::HAS_ONE, 'BAvailableRegion', ['id' => 'id']],
      'countryModel' => [self::HAS_ONE, 'BCountry', ['id' => 'country']]
    ];
  }

  public function beforeSave()
  {
    return false;
  }

  public function getCityName()
  {
    if( $this->isNewRecord )
      return $this->cityName;

    return $this->city;
  }

  public function getRegionName()
  {
    if( $this->isNewRecord )
      return $this->regionName;

    return $this->oblast;
  }

  public function getFederalDistrictName()
  {
    if( $this->isNewRecord )
      return $this->federalDistrictName;

    return $this->okrug;
  }

  public function getCountryName()
  {
    return $this->countryName;
  }

  public function setAvailableCity($availableCity)
  {
    $this->availableCity = $availableCity;
  }

  public function getEnabled()
  {
    if( $this->isNewRecord )
      return $this->enabled;

    return isset($this->availableCity);
  }

  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }

  public function getFederalDistrictList()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'okrug';
    $criteria->distinct = true;

    return CHtml::listData($this->sortByFederalDistrict()->findAll($criteria), 'okrug', 'okrug');
  }

  public function getRegionList()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'oblast';
    $criteria->distinct = true;

    return CHtml::listData($this->sortByRegion()->findAll($criteria), 'oblast', 'oblast');
  }

  public function getCountryList()
  {
    $list = [];

    $countries = Arr::indexBy(BCountry::model()->findAll(), 'id');

    $criteria = new CDbCriteria();
    $criteria->select = 'country';
    $criteria->distinct = true;
    foreach(self::findAll($criteria) as $item)
    {
      $list[$item->country] = isset($countries[$item->country]) ? $countries[$item->country]->name : $item->country;
    }

    return $list;
  }

  public function createNode()
  {
    if( $this->isNewRecord )
      throw new RuntimeException("Ошибка, необходимо найти нужную модель");

    if( $this->country == 'UNK' )
      throw new RuntimeException("Ошибка, нельзя добавить запись с неизвестной страной");

    $availableRegion = new BAvailableRegion();
    $availableRegion->id = $this->getNameIndex('BCity', $this->id, $this->city);
    $availableRegion->country_id = $this->country;
    $availableRegion->federal_district_id = $this->getNameIndex('BFederalDistrict', md5($this->okrug), $this->okrug);
    $availableRegion->region_id = $this->getNameIndex('BRegion', md5($this->oblast), $this->oblast);
    $availableRegion->visible = 1;
    $availableRegion->save();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'enabled' => 'Включен'
    ]);
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $filterParams = Yii::app()->request->getParam(get_class());

    foreach($this->fields as $key => $field)
    {
      if( $param = Arr::get($filterParams, $key) )
      {
        $criteria->compare($field, $param, true);
      }
    }

    if( $this->enabled !== '' )
    {
      $idList = BAvailableRegion::model()->listData('id', 'id');

      if( $this->enabled )
        $criteria->addInCondition('id', $idList);
      else
        $criteria->addNotInCondition('id', $idList);
    }

    return $criteria;
  }

  private function getNameIndex($modelName, $id, $name)
  {
    /**
     * @var BActiveRecord $model
     */
    $model = new $modelName;

    if( $record = $model->findByPk($id) )
      return $record->id;

    $model->name = $name;
    $model->id = $id;
    $model->save(false);
    return $model->id;
  }
}