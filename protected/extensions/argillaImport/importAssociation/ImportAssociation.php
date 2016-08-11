<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importAssociation.components.*');
Yii::import('frontend.extensions.argillaImport.importAssociation.config.*');

class ImportAssociation extends AbstractImport
{
  protected function createWriter()
  {
    return new AssociationWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new AssociationAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}