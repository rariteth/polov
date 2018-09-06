<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process;

interface IProcessStorage
{
  /**
   * @param Process $process
   *
   * @return mixed
   */
  public function setProcess($process);

  /**
   * @param string $name
   *
   * @return mixed
   */
  public function setName($name);

  public function getProcessData();

  public function commit();
}