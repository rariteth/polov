<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data\domain;

class ProductDataStorage
{
  private $data = [];

  public function setData($itemsList)
  {
    foreach($itemsList as $item)
    {
      $this->data[$this->getClass($item)][$item->name] = $item;
    }
  }

  public function findByProperty($dataType, $value)
  {
    if( !isset($this->data[$dataType]) )
      return null;

    foreach($this->data[$dataType] as $datum)
    {
      if( $datum->name == $value )
        return $datum;
    }

    return null;
  }

  public function getNewData()
  {
    $newData = [];
    foreach($this->data as $dataType => $items)
    {
      foreach($items as $item)
      {
        if( empty($item->id) )
          $newData[$dataType][] = $item;
      }
    }
    return $newData;
  }

  private function getClass($class)
  {
    $class = explode('\\', get_class($class));
    return strtolower(end($class));
  }
}