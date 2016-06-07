<?php
Yii::import('frontend.extensions.argillaImport.components.base.logClass.AbstractLogClass');
Yii::import('frontend.extensions.argillaImport.components.config.InterfaceImportConfig');
abstract class AbstractImportConfig extends AbstractLogClass implements InterfaceImportConfig
{
  /**
   * @var AbstractWriterConfig
   */
  protected $writerConfig;

  /**
   * @var AbstractAggregatorConfig
   */
  protected $aggregatorConfig;

  /**
   * @var AbstractReaderConfig
   */
  protected $readerConfig;

  public function init()
  {
    $this->writerConfig = $this->createWriterConfig();
    $this->aggregatorConfig = $this->createAggregatorConfig();
    $this->readerConfig = $this->createReaderConfig();
  }

  /**
   * @return FileLogManager
   */
  public final function getLogger()
  {
    return $this->logger;
  }

  /**
   * @return AbstractWriterConfig
   */
  public final function getWriterConfig()
  {
    return $this->writerConfig;
  }

  /**
   * @return AbstractAggregatorConfig
   */
  public final function getAggregatorConfig()
  {
    return $this->aggregatorConfig;
  }

  public final function getReaderConfig()
  {
    return $this->readerConfig;
  }

  /**
   * @return AbstractWriterConfig
   */
  protected abstract  function createWriterConfig();

  /**
   * @return AbstractAggregatorConfig
   */
  protected abstract function createAggregatorConfig();

  /**
   * @return AbstractReaderConfig
   */
  protected abstract function createReaderConfig();
}