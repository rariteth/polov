<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainderFromTempTable.config.PriceAndRemainderImportConfig');

class ImportPriceAndRemainderFromTempTable extends AbstractImport
{
  protected function createConfig()
  {
    return new PriceAndRemainderImportConfig($this->logger);
  }

  protected function createWriter()
  {
    return new PriceAndRemainderWriter($this->logger);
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