<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange;

use ArrayObject;

class JsonFileIterator
{
  /**
   * @param $file
   *
   * @return ArrayObject
   */
  public function createIterator($file)
  {
    $fileData = file_get_contents($file);
    $json = json_decode($fileData);

    return new ArrayObject($json);
  }
}