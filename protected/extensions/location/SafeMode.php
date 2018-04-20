<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\location;
use Yii, CHttpCookie;

class SafeMode
{
  const COOKIE_KEY = 'resolveLocationSafeMode';

  const SAFE_MODE_LIMIT = 30 * 30; // 1 час

  public function on()
  {
    $cookie = new CHttpCookie('resolveLocationSafeMode', 1);
    $cookie->expire = time() + self::SAFE_MODE_LIMIT;
    Yii::app()->request->cookies[self::COOKIE_KEY] = $cookie;
  }

  public function off()
  {
    unset(Yii::app()->request->cookies[self::COOKIE_KEY]);
  }

  public function isOn()
  {
    $cookie = Yii::app()->request->cookies[self::COOKIE_KEY];

    return $cookie && $cookie->value;
  }

  public function getLocation()
  {
    $location = new LocationObject();
    $location->setId('0c5b2444-70a0-4932-980c-b4dc0d3f02b5');
    $location->setCity('Москва');

    return $location;
  }
}