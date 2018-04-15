<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.import.ImportInterface');
Yii::import('frontend.extensions.argillaImport.components.base.logClass.InterfaceLogClass');
Yii::import('frontend.share.components.FileLogManager');

abstract class AbstractImport implements ImportInterface, InterfaceLogClass
{
  /**
   * @var AbstractAggregator
   */
  protected $aggregator;

  /**
   * @var AbstractWriter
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
   * @var InterfaceImportConfig
   */
  protected $config;

  public function __construct(FileLogManager $logger)
  {
    $this->logger = $logger;
  }

  public function init()
  {
    $this->config = $this->createConfig();
    $this->config->init();

    $this->writer = $this->createWriter();
    $this->writer->setConfig($this->config->getWriterConfig());

    $this->aggregator = $this->createAggregator();
    $this->aggregator->setWriter($this->writer);
    $this->aggregator->setConfig($this->config->getAggregatorConfig());

    $this->reader = $this->createReader();
    $this->reader->setAggregator($this->aggregator);
    $this->reader->setConfig($this->config->getReaderConfig());
  }

  public function run()
  {
    $this->reader->run();
  }

  /**
   * @return InterfaceImportConfig
   */
  abstract protected function createConfig();

  /**
   * @return InterfaceWriter
   */
  abstract protected function createWriter();

  /**
   * @return InterfaceAggregator
   */
  abstract protected function createAggregator();

  /**
   * @return InterfaceReader
   */
  abstract protected function createReader();
}