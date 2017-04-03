<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BAvailableRegion
 *
 * @method static BAvailableRegion model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $country_id
 * @property string $federal_district_id
 * @property string $region_id
 * @property integer $visible
 * @property integer $show_default
 *
 * @property BCity $city
 * @property BRegion $region
 * @property BFederalDistrict $federalDistrict
 * @property BCountry $country
 */
class BAvailableRegion extends BActiveRecord
{
  const MOSCOW = 2097; //Москва

  protected $cityName;

  protected $regionName;

  protected $federalDistrictName;

  protected $countryName;

  protected $fields = [
    'cityName' => 'city',
    'regionName' => 'region',
    'federalDistrictName' => 'federalDistrict',
    'countryName' => 'country',
  ];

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

  public function relations()
  {
    return [
      'city' => [self::HAS_ONE, 'BCity', ['id' => 'id']],
      'region' => [self::HAS_ONE, 'BRegion', ['id' => 'region_id']],
      'federalDistrict' => [self::HAS_ONE, 'BFederalDistrict', ['id' => 'federal_district_id']],
      'country' => [self::HAS_ONE, 'BCountry', ['id' => 'country_id']]
    ];
  }

  public function defaultScope()
  {
    return [
      'with' => ['city', 'region', 'federalDistrict', 'country']
    ];
  }

  public function getCityName()
  {
    if( $this->isNewRecord )
      return $this->cityName;

    if( !isset($this->city) )
      return null;

    return $this->city->name;
  }

  public function setCityName($cityName)
  {
    $this->cityName = $cityName;
  }

  public function getRegionName()
  {
    if( $this->isNewRecord )
      return $this->regionName;

    if( !isset($this->region) )
      return null;

    return $this->region->name;
  }

  public function setRegionName($regionName)
  {
    $this->regionName = $regionName;
  }

  public function getFederalDistrictName()
  {
    if( $this->isNewRecord )
      return $this->federalDistrictName;

    if( !isset($this->federalDistrict) )
      return null;

    return $this->federalDistrict->name;
  }

  public function setFederalDistrictName($federalDistrictName)
  {
    $this->federalDistrictName = $federalDistrictName;
  }

  public function getCountryName()
  {
    if( $this->isNewRecord )
      return $this->countryName;

    if( !isset($this->country) )
      return null;

    return $this->country->name;
  }

  public function setCountryName($countryName)
  {
    $this->countryName = $countryName;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'cityName' => 'Город',
      'regionName' => 'Область',
      'federalDistrictName' => 'Федеральный округ',
      'countryName' => 'Страна',
      'show_default' => 'Основной город'
    ]);
  }

  public function getTitle()
  {
    return implode(' / ', [$this->getCountryName(), $this->getFederalDistrictName(), $this->getRegionName(), $this->getCityName()]);
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria = parent::getSearchCriteria($criteria);
    $filterParams = Yii::app()->request->getParam(get_class());

    foreach($this->fields as $key => $field)
    {
      if( $param = Arr::get($filterParams, $key) )
      {
        $criteria->compare($field.'.name', $param, true);
      }
    }

    return $criteria;
  }

  protected function getSearchParams()
  {
    $sortAttributes = ['*'];

    foreach($this->fields as $key => $field)
    {
      $sortAttributes[$key] = [
        'asc' => "{$field}.name ASC",
        'desc' => "{$field}.name DESC",
      ];
    }

    $sort = new CSort();
    $sort->defaultOrder = 't.id ASC';
    $sort->attributes = $sortAttributes;

    return array(
      'sort' => $sort,
    );
  }
}