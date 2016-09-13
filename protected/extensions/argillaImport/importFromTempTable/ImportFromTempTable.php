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

class ImportFromTempTable extends AbstractImport
{
  protected function createConfig()
  {
    $config = new TempTableImportConfig($this->logger);
    $config->clearAll = false;
    return $config;
  }

  protected function createWriter()
  {
    return new Writer($this->logger);
  }

  protected function createAggregator()
  {
    return new TempTableAggregator($this->logger);
  }

  protected function createReader()
  {
    return new TempTableReader($this->logger);
  }
}