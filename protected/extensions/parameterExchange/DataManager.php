<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange;

use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\catalogExchange\data\IFilter;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\reader\Bundle;

class DataManager implements IDataManager
{
  public function createWriterActions(Bundle $bundle)
  {
    $e = 4;
  }

  public function addFilter(IFilter $filter)
  {
    // TODO: Implement addFilter() method.
  }

  public function addHandler(IHandler $handler)
  {
    // TODO: Implement addHandler() method.
  }
}