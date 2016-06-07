<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface InterfaceImportConfig
{
  public function init();

  public function getLogger();

  public function getImportType();

  public function getWriterConfig();

  public function getAggregatorConfig();

  public function getReaderConfig();
}