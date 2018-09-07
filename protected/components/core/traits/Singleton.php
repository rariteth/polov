<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\traits;

use ReflectionClass, ReflectionException;

trait Singleton
{
  private static $instance;

  /**
   * @return mixed
   * @throws ReflectionException
   */
  public static function getInstance()
  {
    if( !isset(self::$instance) )
    {
      $reflection = new ReflectionClass(__CLASS__);
      self::$instance = $reflection->newInstanceArgs(func_get_args());
    }

    return self::$instance;
  }

  final private function __clone()
  {
  }

  final private function __wakeup()
  {
  }
}