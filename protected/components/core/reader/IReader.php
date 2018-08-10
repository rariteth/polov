<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\reader;

use Traversable;

interface IReader
{
  public function setIterator(Traversable $iterator);

  public function setOnReadCallback(ICallable $callable);

  public function run();
}