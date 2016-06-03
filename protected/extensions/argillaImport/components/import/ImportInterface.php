<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface ImportInterface
{
  /**
   * @param FileLogManager $logger
   *
   * @return mixed
   */
  public function init($logger = null);

  public function run();
}