<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractReader
{
  /**
   * @var AbstractAggregator
   */
  protected $aggregator;

  /**
   * @var FileLogManager
   */
  protected $logger;

  public function __construct(ConsoleFileLogger $logger)
  {
    $this->logger = $logger;
  }

  public function setAggregator(AbstractAggregator $aggregator)
  {
    $this->aggregator = $aggregator;
  }

  public function run()
  {
    $this->start();
    $this->process();
    $this->finish();
  }

  abstract protected function start();

  abstract protected function finish();

  abstract protected function process();
}