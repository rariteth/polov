<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.CsvOfferAggregatorConfig');
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.config.CsvOfferReaderConfig');

class CsvOfferImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvOfferAggregatorConfig();

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new CsvWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->addAllowedUpdateAttribute('url');
    $writerConfig->addAllowedUpdateAttribute('notice');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    return new CsvOfferReaderConfig();
  }

  public function getImportType()
  {
    return ImportCreator::OFFER_FROM_CSV;
  }
}