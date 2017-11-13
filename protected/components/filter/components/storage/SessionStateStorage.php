<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\storage;

use Yii, Arr;
Yii::import('frontend.share.helpers.Arr');

class SessionStateStorage implements InterfaceStateStorage
{
  const COMMON_SESSION_KEY = '__filter';

  private $filterKey;

  public function setFilterKey($filterKey)
  {
    $this->filterKey = $filterKey;
  }

  public function getState()
  {
    $session = Yii::app()->session[self::COMMON_SESSION_KEY];
    $data = Arr::get($session, $this->filterKey, []);

    return $data;
  }

  public function setState($state)
  {
    $session = Yii::app()->session[self::COMMON_SESSION_KEY];
    $session[$this->filterKey] = $state;
    Yii::app()->session[self::COMMON_SESSION_KEY] = $session;
  }
}