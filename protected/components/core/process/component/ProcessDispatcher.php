<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\component;

use CFileHelper, Yii;

class ProcessDispatcher
{
  private $dir = 'process';

  /**
   * @return IProcessStatus[]
   */
  public function getProcessInfo()
  {
    $data = [];
    $path = Yii::getPathOfAlias('frontend.runtime').DIRECTORY_SEPARATOR.trim($this->dir, '\/');
    if( !file_exists($path) )
      CFileHelper::createDirectory($path, 0777);

    $files = CFileHelper::findFiles($path, ['fileTypes' => ['process'], 'level' => 0]);
    foreach($files as $file)
    {
      $name = basename($file, '.process');
      $storage = new ProcessFileStorage($name);
      if( !($processStatus = $storage->extractProcessStatus()) )
        continue;

      $data[$name] = $processStatus;
    }

    return $data;
  }
}