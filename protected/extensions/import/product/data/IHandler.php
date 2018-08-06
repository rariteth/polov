<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\ext\catalogExchange\data;


use argilla\ext\command\ICommand;
use argilla\ext\reader\Bundle;

interface IHandler
{
  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   */
  public function createCommandList(Bundle $bundle);
}