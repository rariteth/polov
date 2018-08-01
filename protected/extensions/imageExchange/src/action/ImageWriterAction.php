<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\action;

use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;

class ImageWriterAction implements IWriterAction
{
  public function update(IActionScope $action)
  {
  }

  public function insert(IActionScope $action)
  {
    $e = 4;
  }

  public function delete(IActionScope $action)
  {

  }
}