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

Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');

class ImportImageFromCsv extends AbstractImport
{
  protected function createConfig()
  {
    return new CsvImageImportConfig($this->logger);
  }

  protected function createWriter()
  {
    return new CsvImageWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new CsvImageAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}