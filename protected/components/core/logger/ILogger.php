<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\logger;

interface ILogger
{
  /**
   * @param string $message
   */
  public function log($message);

  /**
   * @param string $message
   */
  public function warning($message);

  /**
   * @param string $message
   */
  public function error($message);

  public function flush();
}