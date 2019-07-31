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
  /** @var SingletonByName[] */
  protected static $instance;

  /**
   * @param string $name
   *
   * @return mixed
   */
  public static function getInstance($name)
  {
    if( !isset(static::$instance[$name]) )
    {
      try
      {
        $reflection = new ReflectionClass(static::class);
      }
      catch(ReflectionException $e)
      {
        die('Ошибка при попытке создания singleton экземпляра '.static::class.PHP_EOL.$e->getMessage());
      }
      static::$instance[$name] = $reflection->newInstanceArgs(func_get_args());
      static::$instance[$name]->init();
    }

    return static::$instance[$name];
  }

  final private function __clone()
  {
  }

  final private function __wakeup()
  {
  }

  protected function init()
  {

  }
}