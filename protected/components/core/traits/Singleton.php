<?php

namespace argilla\core\traits;

use ReflectionClass, ReflectionException;

/**
  Для работы подсказок нужно прописать в phpDock класса: @method static self getInstance()
 * Trait Singleton
 */
trait Singleton
{
  private static $instance;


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