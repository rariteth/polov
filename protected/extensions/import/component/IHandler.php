<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\import\component;


use argilla\core\command\ICommand;
use argilla\core\reader\Bundle;

interface IHandler
{
  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   */
  public function createCommandList(Bundle $bundle);
}