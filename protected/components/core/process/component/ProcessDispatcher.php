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
    $files = CFileHelper::findFiles(Yii::getPathOfAlias('frontend.runtime').DIRECTORY_SEPARATOR.trim($this->dir, '\/'), ['fileTypes' => ['process'], 'level' => 0]);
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