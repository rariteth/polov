<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Подключение в frontend.php
 * 'location' => [
 *   'class' => 'argilla\\ext\\location\\Location',
 *   'resolverClass' => 'argilla\\ext\\dadata\\LocationResolver',
 *   'defaultLocationId' => '0c5b2444-70a0-4932-980c-b4dc0d3f02b5'
 *  ],
 *
 */
namespace argilla\ext\location;

use argilla\ext\location\interfaces\ResolverLocationInterface;
use CApplicationComponent, Exception, CException;
use Yii;

class Location extends CApplicationComponent
{
  /**
   * @var string
   */
  public $resolverClass;

  public $defaultLocationId;

  protected $currentLocation;

  /**
   * @var ResolverLocationInterface
   */
  private $resolverLocation;

  /**
   * @var LocationStorage
   */
  private $storage;

  public function init()
  {
    parent::init();

    $this->currentLocation = $this->getStorage()->loadLocation();

    if( is_null($this->currentLocation) )
    {
      try
      {
        $this->currentLocation = $this->resolve();
        $this->getStorage()->save($this->currentLocation);
      }
      catch(Exception $e)
      {
        $this->setDefaultLocation();
      }
    }
  }

  /**
   * @return LocationObject
   */
  public function getCurrentLocation()
  {
    return $this->currentLocation;
  }

  /**
   * @return LocationObject[]
   * @throws CException
   */
  public function getLocationList()
  {
    return $this->getResolverLocation()->getLocationList();
  }

  public function confirm()
  {
    $this->getStorage()->confirm();
    $this->setCookieConfirm();
  }

  public function setLocationByAddress($address)
  {
    try
    {
      if( $location = $this->getResolverLocation()->resolveByCity($address) )
      {
        $this->currentLocation = $location;
        $this->getStorage()->save($this->currentLocation);
        $this->getStorage()->confirm();
      }
    }
    catch(Exception $e)
    {
      $this->setDefaultLocation();
    }
  }

  public function setLocationById($id)
  {
    try
    {
      if( $location = $this->getResolverLocation()->getById($id) )
      {
        $this->currentLocation = $location;
        $this->getStorage()->save($this->currentLocation);
        $this->getStorage()->confirm();
      }
    }
    catch(Exception $e)
    {
      $this->setDefaultLocation();
    }
  }

  /**
   * @return bool
   */
  public function isConfirmed()
  {
    return $this->getStorage()->isConfirmed();
  }

  /**
   * @return LocationObject|null
   */
  private function resolve()
  {
    $currentLocation = null;
    $currentLocation = $this->getResolverLocation()->resolveByIp(/*\Yii::app()->request->userHostAddress*/!empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);
    if( is_null($currentLocation) )
      $currentLocation = $this->getResolverLocation()->getById($this->defaultLocationId);

    return $currentLocation;
  }

  /**
   * @return ResolverLocationInterface
   */
  private function getResolverLocation()
  {
    if( is_null($this->resolverLocation) )
      $this->resolverLocation = new $this->resolverClass;

    return $this->resolverLocation;
  }

  /**
   * @return LocationStorage
   */
  private function getStorage()
  {
    if( is_null($this->storage) )
      $this->storage = new LocationStorage();

    return $this->storage;
  }

  private function setDefaultLocation()
  {
    $this->currentLocation = $this->getResolverLocation()->getDefaultLocation($this->defaultLocationId);
    $this->getStorage()->save($this->currentLocation);
  }

  private function setCookieConfirm()
  {
    Yii::app()->request->getCookies()->add('CITY_SELECTED', new \CHttpCookie(
      'CITY_SELECTED',
      true,
      [
        'expire' => time() + 60 * 60 * 24 * 14
      ]
    ));
  }

}