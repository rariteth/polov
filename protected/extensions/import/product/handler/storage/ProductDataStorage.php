<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\handler\storage;

class ProductDataStorage
{
  private $data = [];

  public function setData($itemsList)
  {
    foreach($itemsList as $item)
    {
      $this->data[$this->createIndexByClass($item)][$item->name] = $item;
    }
  }

  /**
   * @param string $class
   * @param mixed $value
   *
   * @return null|mixed
   */
  public function findByClass($class, $value)
  {
    $index = $this->createIndexByClass($class);

    if( !isset($this->data[$index]) )
      return null;

    foreach($this->data[$index] as $datum)
    {
      if( $datum->name == $value )
        return $datum;
    }

    return null;
  }

  public function getNewData()
  {
    $newData = [];
    foreach($this->data as $index => $items)
    {
      foreach($items as $item)
      {
        if( empty($item->id) )
          $newData[$index][] = $item;
      }
    }
    return $newData;
  }

  public function createIndexByClass($class)
  {
    $className = is_string($class) ? $class : get_class($class);

    $className = explode('\\', $className);
    return strtolower(end($className));
  }
}