<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importAssociation.config.ImportAssociationConfig');

class ImportCommonAssociation extends AbstractImport
{
  protected function createConfig()
  {
    return new ImportCommonAssociationConfig($this->logger);
  }

  protected function createWriter()
  {
    return new CommonAssociationWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new CommonAssociationAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}