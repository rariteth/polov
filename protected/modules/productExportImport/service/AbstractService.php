<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvConfig;
use argilla\modules\productExportImport\components\ColumnConfig;
use GlobalConfig;

abstract class AbstractService
{
  protected $file = 'catalog';

  protected $columnConfig;

  public function __construct()
  {
    $this->columnConfig = new ColumnConfig();
  }

  public function setFile($file)
  {
    $this->file = $file;
  }

  protected function getCsvConfig()
  {
    return (new CsvConfig())
      ->setFilePath($this->getImportFilePath())
      ->setDelimiter(";");
  }

  public function getImportFilePath()
  {
    return GlobalConfig::instance()->rootPath.'/f/csv/'.$this->file.'.csv';
  }
}