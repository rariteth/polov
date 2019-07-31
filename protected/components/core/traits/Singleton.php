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
   */
  public static function getInstance()
  {
    if( !isset(self::$instance) )
    {
      try
      {
        $reflection = new ReflectionClass(__CLASS__);
      }
      catch(ReflectionException $e)
      {
        die('Ошибка при попытке создания singleton экземпляра '.__CLASS__.PHP_EOL.$e->getMessage());
      }
      self::$instance = $reflection->newInstanceArgs(func_get_args());
      self::$instance->init();
    }

    return self::$instance;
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