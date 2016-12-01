<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.aggregate.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');

Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.components.*');

Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');
Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.components.reader.config.CsvReaderConfig');

Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.CsvOfferAggregatorConfig');

class CsvOfferImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvOfferAggregatorConfig();
    $aggregatorConfig->setGroutIndex(0);

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->addAllowedUpdateAttribute('name');
    $writerConfig->addAllowedUpdateAttribute('articul');
    $writerConfig->addAllowedUpdateAttribute('visible');
    //$writerConfig->addAllowedUpdateAttribute('price');
    //$writerConfig->addAllowedUpdateAttribute('price_old');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new CsvReaderConfig();
    $readerConfig->setPartSize(1000);
    $readerConfig->setCsvDelimiter(';');
    $readerConfig->setImportDirectory('f/import_offers_csv');
    $readerConfig->setHeaderRowIndex(1);
    $readerConfig->setSkipTopRowAmount(1);

    return $readerConfig;
  }
}