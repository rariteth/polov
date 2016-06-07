<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractReaderConfig
{
  protected $partSize;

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

  public function getPartSize()
  {
    return $this->partSize;
  }

  public function getImportDirectory()
  {
    return ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->importDirectory);
  }

  public function getHeaderRowIndex()
  {
    return $this->headerRowIndex;
  }

  public function getSkipTopRowAmount()
  {
    return $this->skipTopRowAmount;
  }

  public function getCsvDelimiter()
  {
    return $this->csvDelimiter;
  }
}