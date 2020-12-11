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
      'collection_id' => 'category_id',
    ));

    $writerConfig->setUniqueAttribute('id');
    $writerConfig->addAllowedUpdateAttribute('notice');
    $writerConfig->addAllowedUpdateAttribute('name');
    $writerConfig->addAllowedUpdateAttribute('visible');
    $writerConfig->addAllowedUpdateAttribute('content');
    $writerConfig->addAllowedUpdateAttribute('url');
    $writerConfig->addAllowedUpdateAttribute('price_raw');
    $writerConfig->addAllowedUpdateAttribute('currency_id');
   /*
    $writerConfig->addAllowedUpdateAttribute('url');
    $writerConfig->addAllowedUpdateAttribute('articul');
    $writerConfig->addAllowedUpdateAttribute('price');*/
    //$writerConfig->addAllowedUpdateAttribute('dump');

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