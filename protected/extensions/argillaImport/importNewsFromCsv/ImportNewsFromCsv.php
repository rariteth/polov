<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importNewsFromCsv.config.CsvNewsImportConfig');

class ImportNewsFromCsv extends AbstractImport
{
  protected function createConfig()
  {
    return new CsvNewsImportConfig($this->logger);
  }

  protected function createWriter()
  {
    $clear = new ClearTable($this->logger);
    $clear->clear = true;
    $clear->clearTables = array(
      '{{news}}'
    );
    $clear->clear();

    return new CsvNewsWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new CsvNewsAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}