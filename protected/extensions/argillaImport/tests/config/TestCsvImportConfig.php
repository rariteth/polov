<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');

class TestCsvImportConfig extends CsvImportConfig
{
  public $importDirectory = '';

  public function createAggregatorConfig()
  {
    return new TestCsvAggregatorConfig();
  }

  public function createReaderConfig()
  {
    return new TestCsvReaderConfig();
  }

  public function getImportType()
  {
    return ImportCreator::FROM_CSV;
  }
}