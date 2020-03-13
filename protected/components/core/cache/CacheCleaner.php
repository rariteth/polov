<?php
namespace argilla\core\cache;

use argilla\core\filesystem\FileSystem;
use Yii;

class CacheCleaner
{
  /**
   * @var FileSystem
   */
  protected $fileSystem;

  protected $rootPatch;

  public function __construct()
  {
    $this->fileSystem = new FileSystem();
    $this->rootPatch = realpath(__DIR__.'/../../../../');
  }

  public function clear()
  {
    $fileCache = new \CFileCache();
    $fileCache->cachePath = $this->rootPatch.'/protected/runtime/cache';
    $fileCache->init();
    $fileCache->flush();

    $fileCache = new \CFileCache();
    $fileCache->cachePath = $this->rootPatch.'/backend/protected/runtime/cache';
    $fileCache->init();
    $fileCache->flush();

    Yii::app()->cache->flush();
  }

  public function clearAll()
  {
    $this->clear();
    $this->clearAssets();
    $this->clearLogs();
    $this->touchConfig();
  }

  public function clearAssets()
  {
    $dirList = [
      $this->rootPatch.'/assets',
      $this->rootPatch.'/backend/assets',
    ];

    foreach($dirList as $dir)
    {
      $this->fileSystem->removeSubdirectories($dir, ['cache/']);
    }
  }

  public function clearLogs()
  {
    $dirList = [
      $this->rootPatch.'/protected/runtime',
      $this->rootPatch.'/backend/protected/runtime',
    ];

    foreach($dirList as $dir)
    {
      $this->fileSystem->removeSubdirectories($dir, ['cache']);
      $this->fileSystem->removeFiles($dir, ['.gitignore']);
      $this->fileSystem->removeSubdirectories($dir.'/cache');
      $this->fileSystem->removeFiles($dir.'/cache', ['.gitignore']);
    }
  }

  private function touchConfig()
  {
    $path = $this->rootPatch.'/protected/config/.env';
    if( file_exists($path) )
    {
      touch($path);
    }
  }
}