<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange;

use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\reader\Bundle;

class ParameterHandler implements IHandler
{
  public function handleBundle(Bundle $bundle)
  {
    $test = $bundle->getItems();

    return [];
  }
}