<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.reader.config.AbstractReaderConfig');
class CsvReaderConfig extends AbstractReaderConfig
{
  /**
   * @var string ('f/csv_import')
   */
  protected $importDirectory;

  /**
   * @var int $headerRowIndex - индекс заголовка (нуменация начинается с 1)
   */
  protected $headerRowIndex = 1;

  /**
   * @var int $skipTopRowAmount - количество попушенних строк с начала файла
   */
  protected $skipTopRowAmount = 1;

  protected $csvDelimiter = ',';

  public function setImportDirectory($importDirectory)
  {
    $this->importDirectory = $importDirectory;
  }

  public function getImportDirectory()
  {
    return ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->importDirectory);
  }

  public function setHeaderRowIndex($headerRowIndex)
  {
    $this->headerRowIndex = $headerRowIndex;
  }

  public function getHeaderRowIndex()
  {
    return $this->headerRowIndex;
  }

  public function setSkipTopRowAmount($skipTopRowAmount)
  {
    $this->skipTopRowAmount = $skipTopRowAmount;
  }


  public function getSkipTopRowAmount()
  {
    return $this->skipTopRowAmount;
  }

  public function setCsvDelimiter($csvDelimiter)
  {
    $this->csvDelimiter = $csvDelimiter;
  }

  public function getCsvDelimiter()
  {
    return $this->csvDelimiter;
  }
}