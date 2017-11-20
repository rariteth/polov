<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\storage;

interface InterfaceStateStorage
{
  public function setFilterKey($filterKey);

  public function getState();

  public function setState($state);
}