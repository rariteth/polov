<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractImport implements ImportInterface
{
  /**
   * @var AbstractAggregator
   */
  protected $aggregator;

  /**
   * @var AbstractImportWriter
   */
  protected $writer;

  /**
   * @var AbstractReader
   */
  protected $reader;

  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @param FileLogManager|null $logger
   *
   * @return mixed|void
   */
  public function init($logger = null)
  {
    $this->logger = $logger;

    $this->writer = $this->createWriter();

    $this->aggregator = $this->createAggregator();

    $this->reader = $this->createReader();
  }

  public function run()
  {
    $this->reader->run();
  }

  /**
   * @return AbstractImportWriter
   */
  abstract protected function createWriter();

  /**
   * @return AbstractAggregator
   */
  abstract protected function createAggregator();

  /**
   * @return AbstractReader
   */
  abstract protected function createReader();
}