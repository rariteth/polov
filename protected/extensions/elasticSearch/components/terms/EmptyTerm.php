<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

use stdClass;

class EmptyTerm implements \JsonSerializable
{
  public function jsonSerialize()
  {
    return new stdClass;
  }
}