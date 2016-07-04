<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');

class TestCsvImageImportConfig extends CsvImageImportConfig
{
  public function createWriterConfig()
  {
    $writerConfig = new CsvImageWriterConfig();
    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->setUploadPath('f/product');

    $writerConfig->addPreview('origin', 4500, 4500);
    $writerConfig->addPreview('big', 600, 460);
    $writerConfig->addPreview('pre', 250, 190);

    $writerConfig->setActionWithSameFiles(CsvImageWriterConfig::FILE_ACTION_RENAME_NEW_FILE);
    $writerConfig->setActionWithExistingRecord(CsvImageWriterConfig::DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING);

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    return new TestCsvImageReaderConfig();
  }
}