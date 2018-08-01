<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\ext\catalogExchange\writer;


use argilla\ext\catalogExchange\writer\actionScope\IActionScope;

interface IWriterAction
{
  public function update(IActionScope $action);

  public function insert(IActionScope $action);

  public function delete(IActionScope $action);
}