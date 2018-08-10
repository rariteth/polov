<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\csv;

class CsvConfig
{
  private $delimiter;

  private $filePath;

  private $enclosure = '"';

  private $escape = '\\';

  /**
   * @return mixed
   */
  public function getEnclosure()
  {
    return $this->enclosure;
  }

  /**
   * @param mixed $enclosure
   */
  public function setEnclosure($enclosure)
  {
    $this->enclosure = $enclosure;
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
  }

  /**
   * @return mixed
   */
  public function getDelimiter()
  {
    return $this->delimiter;
  }

  /**
   * @param mixed $delimiter
   */
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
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

  private function tryCountLines($file)
  {
    $file = realpath($file);
    $result = trim(exec("wc -l '$file'"));

    return intval(substr($result, 0, strpos($result, ' ')));
  }
}