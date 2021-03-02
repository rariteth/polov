<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvConfig;
use argilla\modules\productExportImport\components\ColumnConfig;
use GlobalConfig;

abstract class AbstractService
{
  protected $file = 'exp';

  protected $columnConfig;

  protected $path = 'f/csv';

  public function __construct()
  {
    $this->columnConfig = new ColumnConfig();
  }

  public function setFile($file)
  {
    $this->file = $file;
  }

  /**
   * @param string $path
   */
  public function setPath(string $path)
  {
    $this->path = $path;
  }

  protected function getCsvConfig()
  {
    return (new CsvConfig())
      ->setFilePath($this->getImportFilePath())
      ->setDelimiter(";");
  }

  public function getImportFilePath()
  {
    return GlobalConfig::instance()->rootPath.'/'.trim($this->path, '/').'/'.$this->file.'.csv';
  }
}