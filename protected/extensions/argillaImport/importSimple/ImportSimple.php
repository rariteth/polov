<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importSimple.config.ImportSimpleConfig');

class ImportSimple extends AbstractImport
{
  protected function createConfig()
  {
    return new ImportSimpleConfig($this->logger);
  }

  protected function createWriter()
  {
    return new SimpleWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new SimpleAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}