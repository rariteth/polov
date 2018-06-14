<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvStreamIterator implements Iterator, Countable
{
  protected $rowIndex;

  protected $fileName;

  protected $header;

  protected $handle;

  protected $rowCount;

  protected $row;

  private $delimiter;

  private $endOfFile;

  public function __construct(CsvConfig $csvConfig)
  {
    $this->csvConfig = $csvConfig;

    if( !($this->handle = @fopen($file, 'r')) )
      throw new WarningException('Не удальсь открыть файл '.$file);

    $sizeKb = filesize($file) / 1024 ;
    $sizeMb = $sizeKb / 1024;

    $this->fileName = basename($file);
    $this->delimiter = $delimiter;
    $this->rowCount = $sizeMb <= 1000 ? ImportHelper::countFileLines($file) : 1;

    $this->row = $this->readRow();
  }

  private $csvConfig;

  public function __destruct()
  {
    $this->closeFile();
  }

  public function current()
  {
    return $this->row;
  }

  public function count()
  {
    return $this->rowCount;
  }

  public function next()
  {
    $this->row = $this->readRow();
  }

  public function key()
  {
    return $this->rowIndex;
  }

  public function rewind()
  {
    $this->rowIndex = 0;
    $this->endOfFile = false;
    rewind($this->handle);
  }

  public function valid()
  {
    return !$this->endOfFile;
  }

  protected function readRow()
  {
    $row = fgetcsv($this->handle, null, $this->delimiter);

    if( $row === false )
    {
      $this->endOfFile = true;
      $this->closeFile();
    }

    $this->rowIndex++;

    return $row;
  }

  protected function closeFile()
  {
    if( $this->handle )
    {
      fclose($this->handle);
      $this->handle = null;
    }
  }
}