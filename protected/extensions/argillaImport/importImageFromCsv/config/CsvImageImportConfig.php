<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.config.*');
class CsvImageImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvImageAggregatorConfig();

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new CsvImageWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    return new CsvImageReaderConfig();
  }

  public function getImportType()
  {
    return ImportCreator::IMAGE_BY_CSV;
  }
}