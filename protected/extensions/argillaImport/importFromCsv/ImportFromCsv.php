<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.CsvImportConfig');

class ImportFromCsv extends AbstractImport
{
  protected function createConfig()
  {
    return new CsvImportConfig($this->logger);
  }

  protected function createWriter()
  {
    return new Writer($this->logger);
  }

  protected function createAggregator()
  {
    return new CsvAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}