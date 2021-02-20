<?php

namespace argilla\core\csv;

class CsvBuilder
{
  private $config;

  protected $filePointer;

  protected $filePermission = 0664;

  public function __construct(CsvConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @param int $filePermission
   *
   * @return CsvBuilder
   */
  public function setFilePermission(int $filePermission): CsvBuilder
  {
    $this->filePermission = $filePermission;

    return $this;
  }

  public function create($replaceIfExists = true)
  {
    $dir = dirname($this->config->getFilePath());

    if( !file_exists($dir) )
      \CFileHelper::createDirectory($dir);

    if( $replaceIfExists && file_exists($this->config->getFilePath()) )
    {
      unlink($this->config->getFilePath());
    }

    $this->filePointer = fopen($this->config->getFilePath(), 'w', true);
  }

  public function writePartData($data)
  {
    array_walk($data, function ($item) {
      fputcsv($this->filePointer, $item, $this->config->getDelimiter(), $this->config->getEnclosure(), $this->config->getEscape());
    });
  }

  public function __destruct()
  {
    if( $this->filePointer )
    {
      fclose($this->filePointer);
      chmod($this->config->getFilePath(), $this->filePermission);
    }
  }
}