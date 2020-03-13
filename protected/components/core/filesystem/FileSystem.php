<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\filesystem;

use CFileHelper;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class FileSystem
{
  /**
   * Удалет только поддиректорий из директории $dir
   *
   * @param $dirPath
   * @param array $excludeList
   */
  public function removeSubdirectories($dirPath, array $excludeList = [])
  {
    $subDirList = glob($dirPath.'/*', GLOB_ONLYDIR);
    foreach($subDirList as $dirToRemove)
    {
      if( $this->isExclude($excludeList, basename($dirToRemove)) )
        continue;

      CFileHelper::removeDirectory($dirToRemove);
    }
  }

  public function removeFiles($dirPath, array $excludeList = [])
  {
    $fileList = glob($dirPath.'/*.*');
    foreach($fileList as $file)
    {
      if( $this->isExclude($excludeList, basename($file)) )
        continue;

        unlink($file);
    }
  }

  public function getDirectoryListRecursive($dir)
  {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir), true);

    $list = [];
    foreach ($iterator as $file)
    {
      if( basename($file) != '.' )
        continue;

      $list[] = rtrim($file, '/.');
    }

    return $list;
  }

  /**
   * @param $dir
   *
   * @return \Generator|\SplFileInfo[]
   */
  public function getFileListRecursiveIterator($dir): \Generator
  {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir), TRUE);

    foreach ($iterator as $file)
    {
      if( in_array(basename($file), ['.', '..']) )
        continue;

      yield $file;
    }
  }

  private function isExclude($excludeList, $value)
  {
    foreach($excludeList as $exclude)
    {
      if( $this->clearSlashes($exclude) == $this->clearSlashes($value) )
        return true;
    }

    return false;
  }

  private function clearSlashes($string)
  {
    return trim($string, '\/');
  }
}