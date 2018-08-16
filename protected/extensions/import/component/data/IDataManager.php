<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\component\data;

use argilla\core\reader\Bundle;
use argilla\import\component\IHandler;
use argilla\import\component\IFilter;

interface IDataManager
{
  public function createCommandList(Bundle $bundle);

  public function addFilter(IFilter $filter);

  public function addHandler(IHandler $handler);
}