<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.base.CsvStreamIterator');

class CsvDataIterator extends CsvStreamIterator
{
  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @var AbstractReaderConfig
   */
  protected $config;

  protected $header;

  public function setLogger($logger)
  {
    $this->logger = $logger;
  }

  public function setConfig(AbstractReaderConfig $config)
  {
    $this->config = $config;
  }

  public function current()
  {
    $row = $this->formatRow(parent::current());

    $container = new AggregatorContainer();
    $container->setDebugInfo("Файл ".$this->fileName.", строка ".$this->rowIndex);
    $container->setRawData($row);

    return $container;
  }

  public function rewind()
  {
    parent::rewind();

    $this->setHeader();
  }

  public function getHeader()
  {
    if( !empty( $this->header) )
      return $this->header;

    $this->rewind();

    return $this->header;
  }

  protected function setHeader()
  {
    while($row = $this->readRow())
    {
      if( !is_null($this->config->getHeaderRowIndex()) && $this->rowIndex == $this->config->getHeaderRowIndex() )
      {
        $this->header = $this->formatRow($row);
        break;
      }

      if( $this->rowIndex <= $this->config->getSkipTopRowAmount() )
        continue;
    }

      $this->row = $this->readRow();
  }

  protected function formatRow($row)
  {
    foreach($row as $key => $value)
    {
      $item[$key] = trim($value);
    }

    return $item;
  }
}