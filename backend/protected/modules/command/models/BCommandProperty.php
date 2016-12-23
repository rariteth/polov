<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandProperty implements  ArrayAccess, JsonSerializable
{
  private $data = [];

  public function offsetExists($offset)
  {
    $keys = explode('.', $offset);
    $array = $this->data;
    $exist = array_reduce($keys, function($exist, $key) use (&$array) {
      $exist = $exist && isset($array[$key]);
      $array = $array[$key];
      return $exist;
    }, true);
    return $exist;
  }

  public function offsetGet($offset)
  {
    if($this->offsetExists($offset))
    {
      $value = null;
      $array = $this->data;
      $keys = explode('.', $offset);
      foreach($keys as $key)
      {
        $array = &$array[$key];
      }
      return $array;
    }

    return null;
  }

  public function offsetSet($offset, $value)
  {
    $array = &$this->data;
    $keys = explode('.', $offset);
    while( count($keys) > 1 )
    {
      $key = array_shift($keys);
      if( !isset($array[$key]) || !is_array($array[$key]) )
        $array[$key] = [];
      $array =& $array[$key];
    }
    $array[array_shift($keys)] = $value;
  }

  public function offsetUnset($offset)
  {
    return true;
  }

  public function jsonSerialize()
  {
    return $this->data;
  }
}