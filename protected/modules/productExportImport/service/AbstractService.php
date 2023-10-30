<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvConfig;
use argilla\modules\productExportImport\components\ColumnConfig;
use argilla\modules\productExportImport\components\ColumnConfigOffer;
use argilla\modules\productExportImport\components\FieldConfig;

use GlobalConfig;

abstract class AbstractService
{
  protected $file = 'exp.csv';

  protected $columnConfig;
    
  protected $columnConfigOffer;
    
  protected $fieldConfig;

  protected $path = 'f/csv';

  public function __construct()
  {
    $this->columnConfig = new ColumnConfig();
    $this->columnConfigOffer = new ColumnConfigOffer();
    $this->fieldConfig = new FieldConfig();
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
    return $this->getImportPath().'/'.$this->file;
  }

  public function getImportPath()
  {
    return $this->getFullPath($this->path);
  }

  public function getFullPath($path)
  {
    return GlobalConfig::instance()->rootPath.'/'.trim($path, '/');
  }
}