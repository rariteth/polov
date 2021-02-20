<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\csv;

use Iterator, Countable;

class CsvStreamIterator implements Iterator, Countable
{
  protected $rowIndex;

  protected $handle;

  protected $rowCount;

  protected $endOfFile;

  /**
   * @var CsvConfig
   */
  protected $config;

  /**
   * CsvStreamIterator constructor.
   *
   * @param CsvConfig $config
   *
   * @throws OpenFileException
   */
  public function __construct(CsvConfig $config)
  {
    $this->config = $config;

    if( !($this->handle = @fopen($config->getFilePath(), 'r')) )
    {
      $exception = new OpenFileException('Не удальсь открыть файл '.$config->getFilePath());
      $exception->setFileName($config->getFilePath());
      throw $exception;
    }

    $this->rowCount = $config->countLines();
  }

  public function __destruct()
  {
    $this->closeFile();
  }

  public function current()
  {
    $this->skipLines();

    return $this->readRow();
  }

  protected function skipLines()
  {
    if( empty($this->config->getSkipLines()) )
      return;

    for($i = 0; $i<$this->config->getSkipLines(); $i++)
    {
      $this->readRow();
      $this->next();
    }
  }


  public function count()
  {
    return $this->rowCount;
  }

  public function next()
  {
    ++$this->rowIndex;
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
    return $this->rowIndex < $this->rowCount;
    //return !$this->endOfFile;
  }

  protected function readRow()
  {
    $row = fgetcsv($this->handle, null, $this->config->getDelimiter(), $this->config->getEnclosure(), $this->config->getEscape());

    if( $row === false )
    {
      $this->endOfFile = true;
      $this->closeFile();
    }

    return $this->createRow($row);
  }

  protected function createRow($row)
  {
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