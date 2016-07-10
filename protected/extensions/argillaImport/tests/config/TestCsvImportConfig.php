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
  public function createReaderConfig()
  {
    $readerConfig = new CsvReaderConfig();
    $readerConfig->setPartSize(1000);
    $readerConfig->setCsvDelimiter(';');
    $readerConfig->setImportDirectory('protected/extensions/argillaImport/tests/files/csv_import');
    $readerConfig->setHeaderRowIndex(1);
    $readerConfig->setSkipTopRowAmount(1);

    return $readerConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();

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