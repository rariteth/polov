<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface InterfaceWriter
{
  public function init();

  public function setConfig(AbstractWriterConfig $config);

  /**
   * @return AbstractWriterConfig
   */
  public function getConfig();

  public function writeData(array $data);

  public function report();
}