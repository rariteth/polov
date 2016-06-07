<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');

class CsvImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    return new CsvAggregatorConfig();
  }

  public function createWriterConfig()
  {
    return new CsvWriterConfig();
  }

  public function createReaderConfig()
  {
    return new CsvReaderConfig();
  }

  public function getImportType()
  {
    return ImportCreator::FROM_CSV;
  }
}