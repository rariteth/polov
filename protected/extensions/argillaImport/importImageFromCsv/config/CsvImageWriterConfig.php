<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.config.AbstractWriterConfig');

class CsvImageWriterConfig extends AbstractWriterConfig
{
  /**
   * Пропускаем с предупреждением
   */
  const FILE_ACTION_SKIP_WITH_WARNING = 1;

  /**
   * Пропускаем с без предупреждения(по тихому)
   */
  const FILE_ACTION_SKIP_SILENT = 2;

  /**
   * Заменяем существующий файл
   */
  const FILE_ACTION_REPLACE_OLD = 3;

  /**
   * Переименовывает новый файл в уникальное имя
   */
  const FILE_ACTION_RENAME_NEW_FILE = 4;

  const DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING = 1;

  const DB_ACTION_EXISTING_RECORD_SKIP_SILENT = 2;

  //const DB_ACTION_EXISTING_RECORD_REPLACE = 3;

  protected $sourcePath;

  protected $uploadPath;

  protected $previews;

  protected $actionWithSameFiles;

  protected $actionWithExistingRecord;

  protected $defaultJpegQuality = 90;

  public function setUploadPath($uploadPath)
  {
    $this->uploadPath = $uploadPath;
  }

  public function getUploadPath()
  {
    return ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->uploadPath);
  }

  public function setSourcePath($sourcePath)
  {
    $this->sourcePath = $sourcePath;
  }

  public function getSourcePath()
  {
    return ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->sourcePath);
  }

  public function addPreview($name, $w, $h)
  {
    $this->previews[$name] = array($w, $h);
  }

  public function getPreviews()
  {
    return $this->previews;
  }

  /**
   * @param int $action действия с одинаковыми файлами (FILE_ACTION_SKIP_WITH_WARNING, FILE_ACTION_SKIP_SILENT, FILE_ACTION_REPLACE_OLD)
   */
  public function setActionWithSameFiles($action)
  {
    $this->actionWithSameFiles = $action;
  }

  public function getActionWithSameFiles()
  {
    return $this->actionWithSameFiles;
  }

  public function setActionWithExistingRecord($actionWithExistingRecord)
  {
    return $this->actionWithExistingRecord = $actionWithExistingRecord;
  }

  public function getActionWithExistingRecord()
  {
    return $this->actionWithExistingRecord;
  }

  public function setDefaultJpegQuality($defaultJpegQuality)
  {
    $this->defaultJpegQuality = $defaultJpegQuality;
  }

  public function getDefaultJpegQuality()
  {
    return $this->defaultJpegQuality;
  }
}