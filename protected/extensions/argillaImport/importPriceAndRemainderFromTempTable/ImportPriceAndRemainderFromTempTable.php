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

Yii::import('frontend.extensions.argillaImport.importPriceAndRemainderFromTempTable.components.*');
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainderFromTempTable.*');

class ImportPriceAndRemainderFromTempTable extends AbstractImport
{
  protected function createWriter()
  {
    return new PriceAndRemainderWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new PriceAndRemainderAggregator($this->logger);
  }

  protected function createReader()
  {
    return new PriceAndRemainderReader($this->logger);
  }
}