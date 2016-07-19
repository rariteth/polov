<?php
Yii::import('frontend.models.geoip.*');

/**
 * Class FLocation
 * @property integer $id
 */
class FLocation extends CComponent
{
  const MOSCOW = 2097; //Москва

  private $id;

  private $name;

  private $fullName;

  private $defaultCities;

  public function init()
  {
    if( Yii::app()->params['mode'] == 'console' )
      return;

    $ip = Yii::app()->request->userHostAddress;
    $sessionIndex = '__cityId'.$ip;

    if( empty(Yii::app()->session[$sessionIndex]) )
      Yii::app()->session[$sessionIndex] = $this->resolve($ip);

    $this->id = Yii::app()->session[$sessionIndex];
    $data = RegionTree::model()->getItem($this->id);
    $this->name = !empty($data) ? implode(', ', array($data['city'])) : '';
    $this->fullName = !empty($data) ? implode(', ', array($data['region'], $data['city'])) : '';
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
      $cities = City::model()->showDefault()->findAll();
      $this->defaultCities = Arr::divide($cities, 4);
    }

    return $this->defaultCities;
  }

  private function resolve($ip)
  {
    $id = GeoIp::model()->findCityIndexByIp($ip);

    return RegionTree::model()->findByPk($id) ? $id : self::MOSCOW;
  }
}