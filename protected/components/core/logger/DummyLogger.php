<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\logger;

class DummyLogger implements ILogger
{
  public function log($message)
  {

  }

  public function warning($message)
  {

  }

  public function error($message)
  {

  }

  public function flush()
  {

  }
}