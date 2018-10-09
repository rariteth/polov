<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import;

use ZipArchive;

class FileBackup
{
  private $backupPath;

  private $subFolderTemplate;

  /**
   * FileBackup constructor.
   * @throws \Exception
   */
  public function __construct()
  {
    if( !class_exists('ZipArchive') )
    {
      throw new \Exception('Ошибка, zip модуль не установлен');
    }
  }

  public function setBackupPath($backupPath)
  {
    $this->backupPath = $backupPath;
  }

  public function setSubFolderTemplate($subFolderTemplate = 'Y-m')
  {
    $this->subFolderTemplate = $subFolderTemplate;
  }

  public function backupFileListToZip($backupFilePath, $files)
  {
    $zip = new ZipArchive;
    if( $zip->open($backupFilePath, ZipArchive::CREATE) !== true )
    {
      throw new \RuntimeException("Невозможно открыть $backupFilePath");
    }

    foreach($files as $file)
    {
      $zip->addFile($file, basename($file));
    }

    $zip->close();
  }

  public function removeFilesAndDirectories($path)
  {
    $e = 4;
    array_map(function ($file) {
      if( file_exists($file) && !is_dir($file) )
      {
        unlink($file);
      }
    }, \CFileHelper::findFiles($path));

    array_map(function ($file) {
      if( file_exists($file) && is_dir($file) )
      {
        \CFileHelper::removeDirectory($file);
      }
    }, glob($path.'/*'));
  }

  public function createBackupFilePath($fileName)
  {
    if( $this->subFolderTemplate )
      return \ImportHelper::createPath($this->createSubFolder(), $this->generateBackupName($fileName, '_d_His'));

    return \ImportHelper::createPath($this->backupPath, $this->generateBackupName($fileName));
  }

  private function createSubFolder()
  {
    /*    if( !file_exists($this->backupPath) )
          \CFileHelper::createDirectory($this->backupPath);*/

    $backupPath = \ImportHelper::createPath($this->backupPath, date($this->subFolderTemplate));

    if( !file_exists($backupPath) )
      \CFileHelper::createDirectory($backupPath);

    return $backupPath;
  }

  private function generateBackupName($fileName, $suffixTemplate = '_Y-m-d_His', $prefixTemplate = '')
  {
    $fileName = basename($fileName);
    $fileNameArray = explode('.', $fileName);

    $fileName = date($prefixTemplate).$fileNameArray[0].date($suffixTemplate).'.'.$fileNameArray[1];

    return $fileName;
  }
}