<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregate
{
  /**
   * @var AbstractAggregatorConfig
   */
  protected $config;

  /**
   * @var ImportDataProcessor
   */
  protected $importDataProcessor;

  public function __construct(AbstractAggregatorConfig $config)
  {
    $this->config = $config;
    $this->importDataProcessor = new ImportDataProcessor();
  }

  public abstract function prepareData(array $data);
}