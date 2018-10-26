<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\core\filesystem\FileSystem;

class CacheCommand extends CConsoleCommand
{
  /**
   * @var FileSystem
   */
  protected $fileSystem;

  public function init()
  {
    $this->fileSystem = new FileSystem();
  }

  public function actionClear()
  {
    Yii::app()->cache->flush();
  }

  public function actionClearAll()
  {
    $this->actionClear();
    $this->actionClearAssets();
    $this->actionClearLogs();
    $this->touchConfig();
  }

  public function actionClearAssets()
  {
    $dirList = [
      __DIR__.'/../../assets',
      __DIR__.'/../../backend/assets',
    ];

    foreach($dirList as $dir)
    {
      $this->fileSystem->removeSubdirectories($dir, ['cache/']);
    }
  }

  public function actionClearLogs()
  {
    $dirList = [
      __DIR__.'/../runtime',
      __DIR__.'/../../backend/protected/runtime',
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
    $path = __DIR__.'/../protected/config/.env';
    if( file_exists($path) )
    {
      touch($path);
    }
  }
}