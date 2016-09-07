<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.CsvOfferImportConfig');

class ImportOffersFromCsv extends AbstractImport
{
  protected function createConfig()
  {
    return new CsvOfferImportConfig($this->logger);
  }

  protected function createWriter()
  {
    return new CsvOfferWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new CsvOfferAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}