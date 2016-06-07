<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface InterfaceReader
{
  public function setConfig(AbstractReaderConfig $config);

  public function run();

  public function setAggregator(InterfaceAggregator $aggregator);
}