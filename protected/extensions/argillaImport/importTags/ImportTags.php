<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importTags.config.ImportTagsConfig');
Yii::import('frontend.extensions.argillaImport.components.import.AbstractImport');

class ImportTags extends AbstractImport
{
  protected function createConfig()
  {
    return new ImportTagsConfig($this->logger);
  }

  protected function createWriter()
  {
    return new TagsWriter($this->logger);
  }

  protected function createAggregator()
  {
    return new TagsAggregator($this->logger);
  }

  protected function createReader()
  {
    return new CsvReader($this->logger);
  }
}