<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregator extends AbstractLogClass implements InterfaceAggregator
{
  /**
   * @var InterfaceWriter
   */
  protected $writer;

  /**
   * @var AbstractAggregatorConfig
   */
  protected $config;

  /**
   * @var InterfaceBuffer
   */
  protected $buffer;

  final public function setWriter(InterfaceWriter $writer)
  {
    $this->writer = $writer;
  }

  final public function setConfig(AbstractAggregatorConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @return AbstractAggregatorConfig
   */
  final public function getConfig()
  {
    return $this->config;
  }

  public function init()
  {
    $this->writer->init();
    $this->buffer = $this->config->createBuffer();
    $this->buffer->setOnFullEventHandler(function($data) {
      if( !is_null($data) )
        $this->writer->writeData($data);
    });
  }

  public function start()
  {

  }

  public function collectData(AggregatorContainer $container)
  {
    $processedData = $this->processData($container);

    $this->buffer->add($processedData);
  }

  public function finish()
  {
    $this->buffer->raiseEventOnFull();
    $this->writer->report();
  }

  /**
   * @param AggregatorContainer $container
   *
   * @return array
   */
  protected function processData(AggregatorContainer $container)
  {
    return $container;
  }
}