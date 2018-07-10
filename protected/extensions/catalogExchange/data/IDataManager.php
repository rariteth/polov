<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data;

use argilla\ext\reader\Bundle;

interface IDataManager
{
  public function createWriterActions(Bundle $bundle);

  public function addFilter(IFilter $filter);

  public function addHandler(IHandler $handler);
}