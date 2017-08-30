<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.config.PriceAndRemainderImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.AbstractImport');

class ImportPriceAndRemainder extends AbstractImport
{
  public $updateOnlyChanged = 1;

  protected function createConfig()
  {
    return new PriceAndRemainderImportConfig($this->logger);
  }

  protected function createWriter()
  {
    $writer = new PriceAndRemainderWriter($this->logger);
    return $writer;
  }

  protected function createAggregator()
  {
    $aggregator = new PriceAndRemainderAggregator($this->logger);
    $aggregator->updateOnlyChanged = $this->updateOnlyChanged;
    return $aggregator;
  }

  protected function createReader()
  {
    $reader = new PriceAndRemainderReader($this->logger);
    $reader->updateOnlyChanged = $this->updateOnlyChanged;
    return $reader;
  }
}