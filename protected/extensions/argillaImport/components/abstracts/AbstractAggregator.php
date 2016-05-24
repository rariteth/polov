<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregator
{
  /**
   * @var AbstractAggregatorConfig
   */
  protected $config;

  /**
   * @var array
   */
  protected $data;

  /**
   * @var AbstractImportWriter
   */
  protected $writer;

  protected $header;

  private $lastGroupIndex;

  private $innerIndexCounter;

  private $itemBufferCounter;

  public function init()
  {
    $this->clearData();
    $this->writer->init();
  }

  /**
   * @param $config  AbstractAggregatorConfig
   */
  public function setConfig($config)
  {
    $this->config = $config;
  }

  /**
   * @return AbstractAggregatorConfig
   */
  public function getConfig()
  {
    return $this->config;
  }

  public function setWriter(AbstractImportWriter $writer)
  {
    $this->writer = $writer;
  }

  abstract public function process($data, $rowIndex, $file, $groupIndex);

  public function collect($data, $rowIndex, $file)
  {
    $groupIndex = !empty($this->config->groupByColumn) || $this->config->groupByColumn === 0 ? $data[$this->config->groupByColumn] : $this->innerIndexCounter++;

    $this->itemBufferCounter++;

    if( $this->config->collectItemBufferSize )
    {
      if( $this->lastGroupIndex != $groupIndex && $this->itemBufferCounter >= $this->config->collectItemBufferSize )
      {
        $this->writer->writePartial($this->data);
        $this->clearData();
        $this->itemBufferCounter = 0;
      }

      if( !empty($this->groupByColumn) )
      {
        $this->lastGroupIndex = $groupIndex;
      }
    }

    $this->process($data, $rowIndex, $file, $groupIndex);
  }

  public function end()
  {
    if( is_null($this->config->collectItemBufferSize) )
    {
      $this->writer->writeAll($this->data);
    }
    else
    {
      $this->writer->writePartial($this->data);
    }

    $this->clearData();
    $this->writer->showStatistics();
  }

  public function setHeader($header)
  {
    $this->header = $header;
  }

  protected function clearData()
  {
    $this->data = array();
  }
}