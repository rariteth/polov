<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\process\component;

class ProcessFileStorage implements IProcessStorage
{
  protected $dir = 'process';

  protected $processName;

  /**
   * @var IProcessStatus
   */
  protected $processStatus;

  public function __construct($processName)
  {
    $this->processName = $processName;
  }

  /**
   * @return ProcessStatus|null
   */
  public function extractProcessStatus()
  {
    if( $json = @file_get_contents($this->getFilePath()) )
    {
      $data = json_decode($json);

      $className = $data->processStatusClass;

      return $className::createFromJson($json);
    }

    return null;
  }

  public function setProcessStatus(IProcessStatus $processStatus)
  {
    $this->processStatus = $processStatus;
  }

  public function commit()
  {
    $json = json_encode($this->processStatus);
    file_put_contents($this->getFilePath(), $json, LOCK_EX);
  }

  private function getFilePath()
  {
    $dir = realpath(__DIR__.'/../../../../runtime').DIRECTORY_SEPARATOR.trim($this->dir);

    if( !file_exists($dir) )
      \CFileHelper::createDirectory($dir, intval('777', 8));

    return $dir.DIRECTORY_SEPARATOR.$this->processName.'.'.'process';
  }
}