<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\location;

use Yii, Arr;

class LocationStorage
{
  const SESSION_PREFIX = '__location_storage';

  /**
   * @return LocationObject
   */
  public function loadLocation()
  {
    $session = Yii::app()->session[self::SESSION_PREFIX];
    if( !$location = Arr::get($session, 'location', false) )
      return null;

    $locationObject = unserialize($location);
    return $locationObject;
  }

  public function save($locationObject)
  {
    $session = Yii::app()->session[self::SESSION_PREFIX];
    $session['location'] = serialize($locationObject);
    Yii::app()->session[self::SESSION_PREFIX] = $session;
  }

  public function confirm()
  {
    $session = Yii::app()->session[self::SESSION_PREFIX];
    $session['confirmed'] = true;
    Yii::app()->session[self::SESSION_PREFIX] = $session;
  }

  public function isConfirmed()
  {
    $session = Yii::app()->session[self::SESSION_PREFIX];
    return Arr::get($session, 'confirmed', false);
  }
}