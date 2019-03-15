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
Yii::import('frontend.extensions.argillaImport.components.reader.config.*');

/**
 * Для загружки картинок по произвольному полю продуктов, например articul
 * нужно прописать это поле в:
 *  $aggregatorConfig->setUniqueAttribute('articul');
 *  $writerConfig->setUniqueAttribute('articul');
 * ini файле:
 *  вместо id = Колонка прописать articul = Колонка
 * Class CsvImageImportConfig
 */
class CsvImageImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvImageAggregatorConfig();
    $aggregatorConfig->setBufferSize(100);
    $aggregatorConfig->setGroutIndex(0);
    $aggregatorConfig->setUniqueAttribute('sync_id');
    $aggregatorConfig->setFileListDelimiter(',');

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new CsvImageWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->setUploadPath('f/product');
    $writerConfig->setSourcePath('f/src/images');
    $writerConfig->setDefaultJpegQuality(97);
    $writerConfig->addPreview('origin', 4500, 4500);
    $writerConfig->addPreview('big', 505, 1024);
    $writerConfig->addPreview('pre', 294, 640);


    $writerConfig->setActionWithSameFiles(CsvImageWriterConfig::FILE_ACTION_RENAME_NEW_FILE);
    $writerConfig->setActionWithExistingRecord(CsvImageWriterConfig::DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING);

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new CsvReaderConfig();
    $readerConfig->setPartSize(100);
    $readerConfig->setCsvDelimiter(',');
    $readerConfig->setImportDirectory('f/import_image_csv');
    $readerConfig->setHeaderRowIndex(1);
    $readerConfig->setSkipTopRowAmount(1);

    return $readerConfig;
  }
}
