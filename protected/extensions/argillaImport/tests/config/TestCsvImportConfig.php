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
    return new CsvAggregatorConfig();
  }

  public function createReaderConfig()
  {
    return new TestCsvReaderConfig();
  }

  public function createWriterConfig()
  {
    $writerConfig = new CsvWriterConfig();

    $writerConfig->setUniqueAttribute('sync_id');

    $writerConfig->setAssignmentStructure(array(
      'section_id' => 'partition_id',
      'type_id' => 'section_id',
    ));

    $writerConfig->addAllowedUpdateAttribute('name');
    $writerConfig->addAllowedUpdateAttribute('url');

    return $writerConfig;
  }

  public function getImportType()
  {
    return ImportCreator::FROM_CSV;
  }
}