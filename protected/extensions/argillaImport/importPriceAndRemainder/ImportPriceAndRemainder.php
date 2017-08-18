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
  public $updateOnlyChanged = true;

  protected function createConfig()
  {
    return new PriceAndRemainderImportConfig($this->logger);
  }

  protected function createWriter()
  {
    $writer = new PriceAndRemainderWriter($this->logger);
    $writer->updateOnlyChanged = $this->updateOnlyChanged;
    return $writer;
  }

  protected function createAggregator()
  {
    return new PriceAndRemainderAggregator($this->logger);
  }

  protected function createReader()
  {
    return new PriceAndRemainderReader($this->logger);
  }
}