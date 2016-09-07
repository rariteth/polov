<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.base.logClass.InterfaceLogClass');

abstract class AbstractReader extends AbstractLogClass implements InterfaceReader
{
  /**
   * @var AbstractReaderConfig
   */
  protected $config;

  /**
   * @var InterfaceAggregator
   */
  protected $aggregator;

  public function setConfig(AbstractReaderConfig $config)
  {
    $this->config = $config;
  }

  final public function run()
  {
    $this->start();
    $this->read();
    $this->finish();
  }

  final public function setAggregator(InterfaceAggregator $aggregator)
  {
    $this->aggregator = $aggregator;
  }

  abstract protected function start();

  abstract protected function read();

  abstract protected function finish();
}