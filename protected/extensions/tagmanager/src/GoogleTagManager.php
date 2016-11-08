<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\tagmanager;

class GoogleTagManager extends \CApplicationComponent
{
  protected $dataLayer = [];

  /**
   *
   * Добавляет данные в dataLayer. Поддерживаются вложенные данные через '.'
   * $dataLayer->set('offer.id', 13) == {offer: {id: 13}}
   *
   * @param array|string $key
   * @param mixed $value
   */
  public function set($key, $value = null)
  {
    if (is_array($key)) {
      foreach ($key as $innerKey => $innerValue) {
        $this->arraySet($this->dataLayer, $innerKey, $innerValue);
      }
      return;
    }
    $this->arraySet($this->dataLayer, $key, $value);
  }

  /**
   * Очистить данные
   */
  public function clear()
  {
    $this->dataLayer = [];
  }

  /**
   * Возвращает данные в виде массива
   * @return array
   */
  public function toArray()
  {
    return $this->dataLayer;
  }

  /**
   * Возвращает данные в json формате
   * @return string
   */
  public function toJson()
  {
    return json_encode($this->dataLayer);
  }

  /**
   * @see https://github.com/rappasoft/laravel-helpers/blob/master/src/helpers.php#L389
   *
   * @param $array
   * @param $key
   * @param $value
   *
   * @return mixed
   */
  public function arraySet(&$array, $key, $value)
  {
    if( is_null($key) )
      return $array = $value;
    $keys = explode('.', $key);
    while( count($keys) > 1 )
    {
      $key = array_shift($keys);
      // If the key doesn't exist at this depth, we will just create an empty array
      // to hold the next value, allowing us to create the arrays to hold final
      // values at the correct depth. Then we'll keep digging into the array.
      if( !isset($array[$key]) || !is_array($array[$key]) )
        $array[$key] = array();

      $array =& $array[$key];
    }
    $array[array_shift($keys)] = $value;
    return $array;
  }
}