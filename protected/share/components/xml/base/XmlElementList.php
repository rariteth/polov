<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class XmlElementList
{
  /**
   * @param $data
   *
   * @return array
   */
  public static function createByArray($data)
  {
    $elements = array();

    foreach($data as $key => $value)
    {
      $elements[] = new XmlElement($key, $value);
    }

    return $elements;
  }
}