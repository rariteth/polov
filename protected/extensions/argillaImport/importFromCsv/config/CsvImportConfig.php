<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.*');
Yii::import('frontend.extensions.argillaImport.components.reader.config.*');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');
Yii::import('frontend.extensions.argillaImport.components.import.*');

Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.aggregate.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');

class CsvImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvAggregatorConfig();
    $aggregatorConfig->setGroutIndex(0);

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();
    $writerConfig->setAssignmentStructure(array(
      'section_id' => 'partition_id',
      'type_id' => 'section_id',
      'collection_id' => 'type_id'
    ));

    $writerConfig->setUniqueAttribute('sync_id');

    $writerConfig->addAllowedUpdateAttribute('url');
    $writerConfig->addAllowedUpdateAttribute('notice');
    $writerConfig->addAllowedUpdateAttribute('content');
    $writerConfig->addAllowedUpdateAttribute('price');
    $writerConfig->addAllowedUpdateAttribute('visible');
    $writerConfig->addAllowedUpdateAttribute('position');
    $writerConfig->addAllowedUpdateAttribute('name_1c');
    $writerConfig->addAllowedUpdateAttribute('name_market');
    $writerConfig->addAllowedUpdateAttribute('novelty');
    $writerConfig->addAllowedUpdateAttribute('hit');
    $writerConfig->addAllowedUpdateAttribute('sale');
    $writerConfig->addAllowedUpdateAttribute('action');
    $writerConfig->addAllowedUpdateAttribute('gift');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new CsvReaderConfig();
    $readerConfig->setPartSize(1000);
    $readerConfig->setCsvDelimiter(';');
    $readerConfig->setImportDirectory('f/import_csv');
    $readerConfig->setHeaderRowIndex(1);
    $readerConfig->setSkipTopRowAmount(1);

    return $readerConfig;
  }
}