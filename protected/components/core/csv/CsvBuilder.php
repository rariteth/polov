<?php

namespace argilla\core\csv;

class CsvBuilder
{
  private $config;

  public function __construct(CsvConfig $config)
  {
    $this->config = $config;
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

    file_put_contents($this->config->getFilePath(), '', FILE_APPEND | LOCK_EX);
  }

  public function writePartData($data)
  {
    $csv = array_map(function($item) {
      return implode( $this->config->getDelimiter(), $item)."\n";
    }, $data);

    file_put_contents($this->config->getFilePath(), $csv, FILE_APPEND | LOCK_EX);
  }
}