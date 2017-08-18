<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromTempTable.config.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.components.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.components.aggregate.*');

Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.components.*');
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainder.config.*');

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
    /*    $clearTable = new ClearTable($this->logger);
        $clearTable->clear = true;
        $clearTable->clearTables = array(
          '{{remainder}}',
        );
        $clearTable->clear();*/
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();
    $writerConfig->setUniqueAttribute('id');

    $writerConfig->addAllowedUpdateAttribute('price');
    $writerConfig->addAllowedUpdateAttribute('price_old');
    $writerConfig->addAllowedUpdateAttribute('dump');
    $writerConfig->addAllowedUpdateAttribute('amount_main');
    $writerConfig->addAllowedUpdateAttribute('amount_other');
    $writerConfig->addAllowedUpdateAttribute('available_for_order');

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