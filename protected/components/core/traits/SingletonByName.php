<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\traits;

use ReflectionClass, ReflectionException;

trait SingletonByName
{
  protected static $instance;

  /**
   * @param string $name
   *
   * @return mixed
   * @throws ReflectionException
   */
  public static function getInstance($name)
  {
    if( !isset(self::$instance[$name]) )
    {
      $reflection = new ReflectionClass(__CLASS__);
      self::$instance[$name] = $reflection->newInstanceArgs(func_get_args());
    }

    return self::$instance[$name];
  }

  final private function __clone()
  {
  }

  final private function __wakeup()
  {
  }
}