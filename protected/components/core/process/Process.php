<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process;

use JsonSerializable;

class Process implements JsonSerializable
{
  private const NOT_RUNNING = 'not running';

  private const RUNNING = 'running';

  private const FINISHED = 'finished';

  private const BROKE = 'broke';

  private $brokeTextStatus = 'Поцесс был прерван';

  private $textStatus;

  private $status;

  private $singleCopy;

  /**
   * @var IProcessStorage
   */
  private $storage;

  public function __construct($name, $singleCopy = false)
  {
    $this->storage = new ProcessFileStorage();
    $this->storage->setName($name);
    $this->storage->setProcess($this);
    $this->singleCopy = $singleCopy;
    $this->setStatus(static::NOT_RUNNING);
  }

  public function start($textStatus = '')
  {
    $this->setTextStatus($textStatus);
    $this->setStatus(static::RUNNING);
  }

  public function finish($textStatus = '')
  {
    $this->setTextStatus($textStatus);
    $this->setStatus(static::FINISHED);
  }

  public function isRunning()
  {
    return $this->status === static::RUNNING;
  }

  public function setTextStatus($textStatus)
  {
    if( !empty($textStatus) )
    {
      $this->textStatus = $textStatus;
      $this->onChanged();
    }
  }

  public function __destruct()
  {
    $this->setTextStatus($this->brokeTextStatus);
    $this->setStatus(static::BROKE);
  }

  public function jsonSerialize()
  {
    return [
      'status' => $this->status,
      'textStatus' => $this->textStatus,
      'timeChanged' => (new \DateTime())->getTimestamp()
    ];
  }

  private function setStatus($status)
  {
    $this->status = $status;
    $this->onChanged();
  }

  private function onChanged()
  {
    $this->storage->commit();
  }
}