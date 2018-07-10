<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\ext\catalogExchange\writer;


use argilla\ext\catalogExchange\writer\action\IWriteAction;

interface IWriter
{
  public function update(IWriteAction $action);

  public function insert(IWriteAction $action);

  public function delete(IWriteAction $action);
}