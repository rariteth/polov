<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importComponents.*');

class CsvImportImage extends AbstractImport
{
  public function run()
  {
    $this->reader->run();
  }

  protected function createWriter()
  {
    $imageWriter = new ImageWriter($this->logger);
    $imageWriter->previews = array(
      'origin' => array(4500, 4500),
      'big' => array(600, 460),
      'pre' => array(250, 190),
    );
    $imageWriter->uniqueAttribute = 'id';
    $imageWriter->clear = false;
    $imageWriter->clearTables = array('{{product_img}}');
    $imageWriter->defaultJpegQuality = 95;
    $imageWriter->phpThumbErrorExceptionToWarning = true;
    $imageWriter->actionWithSameFiles = ImageWriter::FILE_ACTION_RENAME_NEW_FILE;
    $imageWriter->actionWithExistingRecord = ImageWriter::DB_ACTION_EXISTING_RECORD_SKIP_SILENT;

    return $imageWriter;
  }

  protected function createAggregator()
  {
    $imageAggregator = new ImageAggregator($this->writer);
    $imageAggregator->groupByColumn = ImportHelper::lettersToNumber('a');
    $imageAggregator->imagesColumns = ImportHelper::convertColumnIndexes(ImportHelper::getLettersRange('b-ab'));
    /*    $imageAggregator->replace = array(
      'http://openfish.ru/wa-data/public/shop/products/' => ''
    );*/

    $imageAggregator->collectItemBufferSize = 100;

    return $imageAggregator;
  }

  /**
   * @return ImportCsvReader
   */
  protected function createReader()
  {
    $csvReader = new ImportCsvReader($this->logger);
    $csvReader->csvDelimiter = ',';
    $csvReader->headerRowIndex = 1;
    $csvReader->skipTopRowAmount = 1;
    $csvReader->setFiles(ImportHelper::getFiles('f/import_image'));
    $csvReader->setAggregator($this->aggregator);

    return $csvReader;
  }


}