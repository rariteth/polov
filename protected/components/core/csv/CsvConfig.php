<?php

namespace argilla\core\csv;

class CsvConfig
{
  private $delimiter;

  private $filePath;

  private $enclosure = '"';

  private $escape = '\\';

  private $skipLines = 0;

  /**
   * @return mixed
   */
  public function getEnclosure()
  {
    return $this->enclosure;
  }

  public function setEnclosure($enclosure)
  {
    $this->enclosure = $enclosure;

    return $this;
  }

  /**
   * @return string
   */
  public function getEscape()
  {
    return $this->escape;
  }

  /**
   * @param string $escape
   */
  public function setEscape($escape)
  {
    $this->escape = $escape;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getDelimiter()
  {
    return $this->delimiter;
  }

  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getFilePath()
  {
    return $this->filePath;
  }

  public function getFileName()
  {
    return basename($this->filePath);
  }

  /**
   * @param mixed $filePath
   */
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;

    return $this;
  }

  /**
   * @return int
   */
  public function getSkipLines()
  {
    return $this->skipLines;
  }

  /**
   * @param int $skipLines
   */
  public function setSkipLines($skipLines)
  {
    $this->skipLines = $skipLines;
  }

  public function countLines()
  {
    try
    {
      $sizeKb = filesize($this->filePath) / 1024;
      $sizeMb = $sizeKb / 1024;
      $amountLines = $sizeMb <= 1000 ? $this->tryCountLines($this->filePath) : 1;
    }
    catch(\Exception $e)
    {
      $amountLines = null;
    }

    return $amountLines;
  }

  public function countLineNotEmpty()
  {
    $lines = 0;
    $iterator = new CsvStreamIterator($this);
    foreach($iterator as $row)
    {
      $notEmptyCells = array_filter($row, function ($cell){
        return empty(trim($cell)) ? null : 1;
      });
      if( $notEmptyCells )
        $lines++;
    }

    return $lines;
  }

  private function tryCountLines($file)
  {
    $file = realpath($file);
    $result = trim(exec("wc -l '$file'"));

    return intval(substr($result, 0, strpos($result, ' ')));
  }
}