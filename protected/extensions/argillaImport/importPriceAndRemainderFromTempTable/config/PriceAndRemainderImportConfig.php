<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.aggregator.config.*');
Yii::import('frontend.extensions.argillaImport.components.writer.ClearTable');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');

class PriceAndRemainderImportConfig extends AbstractImportConfig
{
  public function init()
  {
    parent::init();

    $clearTable = new ClearTable($this->logger);
    $clearTable->clear = true;
    $clearTable->clearTables = array(
      '{{warehouse}}',
      '{{remainder}}',
    );
    $clearTable->clear();
  }

  public function getImportType()
  {
    return ImportCreator::PRICE_AND_REMAINDER_TABLES;
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();
    $writerConfig->setUniqueAttribute('id');

    $writerConfig->addAllowedUpdateAttribute('price');
    $writerConfig->addAllowedUpdateAttribute('price_old');

    return $writerConfig;
  }

  public function createAggregatorConfig()
  {
    $aggregatorConfig = new PriceAndRemainderAggregatorConfig();

    return $aggregatorConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new TempTableReaderConfig();
    $readerConfig->setPartSize(1000);

    return $readerConfig;
  }
}