<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process;

class ProcessFileStorage implements IProcessStorage
{
  const BACK_DIR = DIRECTORY_SEPARATOR.'..';

  protected $dir = 'process';

  protected $name;

  protected $process;

  public function setProcess($process)
  {
    $this->process = $process;
  }

  public function setName($name)
  {
    $this->name = $name;
  }

  public function commit()
  {
    $json = json_encode($this->process);
    file_put_contents($this->getFilePath(), $json, LOCK_EX);
  }

  /**
   * @return ProcessDto
   */
  public function getProcessData()
  {
    $json = file_get_contents($this->getFilePath());
    return ProcessDto::createFromJson($json);
  }

  private function getFilePath()
  {
    $dir = trim($this->dir);
    $dir = realpath(__DIR__.static::BACK_DIR.static::BACK_DIR.static::BACK_DIR.DIRECTORY_SEPARATOR.$dir);

    echo $dir;

    die();

    if( !file_exists($dir) )
      \CFileHelper::createDirectory($dir, intval('777', 8));

    return $dir.DIRECTORY_SEPARATOR.$this->name.'.'.'process';
  }
}