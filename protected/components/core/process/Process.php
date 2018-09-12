<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 *
 *  Пример использования:
 *  $process = Process::getInstance('ImportCollection');
 *  $process->start('Импортируются данные коллекции');
 *  sleep(30);
 *  $process->finish('Импорт завершен');
 */
namespace argilla\core\process;

use argilla\core\process\component\IProcessStorage;
use argilla\core\process\component\ProcessFileStorage;
use argilla\core\process\component\ProcessStatus;
use argilla\core\traits\SingletonByName;

use RuntimeException;

/**
 * Class Process - Создавать процесс нужно как singleton Process::getInstance()
 * @method Process static getInstance($name)
 */
class Process
{
  use SingletonByName;

  /**
   * @var IProcessStorage
   */
  private $storage;

  private $processStatus;

  private $name;

  /**
   * @var bool Использцется для уничтожения вторичных экзкмпляров процесса, без записи статуса в храниляше
   */
  private $silentDestroy = false;

  public function __construct($name)
  {
    $this->name = $name;

    $this->storage = new ProcessFileStorage($this->name);
    if( !($this->processStatus = $this->storage->extractProcessStatus()) )
    {
      $this->processStatus = new ProcessStatus($this->name);
    }
    $this->storage->setProcessStatus($this->processStatus);
  }

  public function start($textStatus = '')
  {
    $this->silentDestroy = false;

    if( $this->processStatus->isRunning() )
    {
      $this->silentDestroy = true;
      throw new RuntimeException('Ошибка не возможно запустить новый экземпляр процесса '.$this->name.', процесс уже запущен.');
    }

    $this->processStatus->start($textStatus);
    $this->storage->commit();
  }

  public function finish($textStatus = '')
  {
    $this->processStatus->finish($textStatus);
    $this->storage->commit();

    $this->silentDestroy = true;
  }

  public function isRunning()
  {
    return $this->processStatus->isRunning();
  }

  public function setTextStatus($textStatus)
  {
    $this->processStatus->setTextStatus($textStatus);
    $this->storage->commit();
  }

  public function __destruct()
  {
    if( $this->silentDestroy )
      return;

    $this->processStatus->broke();
    $this->storage->commit();
  }
}