<?php
namespace argilla\location;

use argilla\ext\dadata\DaDataApi;
use Yii, CApplicationComponent;

Yii::import('frontend.models.geoip.*');

/**
 * Class FLocation
 * @property integer $id
 */
class FLocation extends CApplicationComponent
{
  const MOSCOW = 2097; //Москва

  const MOSCOW_REGION = '687a3cb544818a00175a60b1402ba800';

  private $id;

  private $name;

  private $fullName;

  private $defaultCities;

  private $groupedCities;

  private $moscowRegion;

  public function init()
  {
    if( Yii::app()->params['mode'] == 'console' )
      return;

    $ip = Yii::app()->request->userHostAddress;
    $sessionIndex = '__cityId'.$ip;

    $client = $this->getSource();

    $byIp = $client->resolveByIp('217.170.124.106');
    $byAddress = $client->resolveByAddress('Г. Тула');


    if( empty(Yii::app()->session[$sessionIndex]) )
      Yii::app()->session[$sessionIndex] = $this->resolve($ip);

    $this->id = Yii::app()->session[$sessionIndex];
    $data = RegionTree::model()->getItem($this->id);
    $this->name = !empty($data) ? implode(', ', array($data['city'])) : '';
    $this->fullName = !empty($data) ? implode(', ', array($data['region'], $data['city'])) : '';

    $this->moscowRegion = $data['region_id'] == self::MOSCOW_REGION;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getFullName()
  {
    return $this->fullName;
  }

  public function change($id)
  {
    $ip = Yii::app()->request->userHostAddress;
    $sessionIndex = '__cityId'.$ip;
    Yii::app()->session[$sessionIndex] = $id;
  }

  public function isMoscow()
  {
    return $this->getId() == self::MOSCOW;
  }

  public function isMoscowRegion()
  {
    return $this->moscowRegion;
  }

  public function isNotConfirmedRegion()
  {
    return empty(Yii::app()->request->cookies['__confirmed_region']->value);
  }

  public function cancelConfirmRegion()
  {
    Yii::app()->request->cookies['__confirmed_region'] = new CHttpCookie('__confirmed_region', true, array('expire' => time() + 60 * 60 * 24 * 180));
  }

  public function getDefaultCities()
  {
    if( $this->defaultCities == null )
    {
      $cities = City::model()->defaultCityScope()->findAll();
      $this->defaultCities = Arr::divide($cities, 4);
    }

    return $this->defaultCities;
  }

  public function getCitiesGroupedByLetter()
  {
    if( $this->groupedCities == null )
    {
      $criteria = new CDbCriteria();
      $criteria->order = 'name';

      foreach(City::model()->specialSortScope()->findAll($criteria) as $city)
      {
        $letter = Utils::ucfirst(substr($city->name, 0, 2));
        $index = Utils::ordUtf8($letter);
        if( !isset($this->groupedCities[$index]) )
        {
          $this->groupedCities[$index] = array(
            'id' => $index,
            'letter' => $letter,
            'cities' => array()
          );
        }
        $this->groupedCities[$index]['cities'][$city->id] = $city->name;
      }
    }

    return $this->groupedCities;
  }

  private function resolve($ip)
  {
    $id = GeoIp::model()->findCityIndexByIp($ip);

    return RegionTree::model()->findByPk($id) ? $id : self::MOSCOW;
  }

  private function getSource()
  {
    $client = new DaDataApi();

    return $client;
  }
}