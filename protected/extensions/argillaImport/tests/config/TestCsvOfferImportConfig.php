<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.CsvOfferImportConfig');

class TestCsvOfferImportConfig extends CsvOfferImportConfig
{
  public function createReaderConfig()
  {
    return new TestCsvOfferReaderConfig();
  }
}