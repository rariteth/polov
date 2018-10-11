<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\component;

use JsonSerializable, DateTime;

class ProcessStatus implements IProcessStatus, JsonSerializable
{
  const RUNNING = 'running';

  const NOT_RUNNING = 'not running';

  const FINISHED = 'finished';

  const BROKE = 'broke';

  private $name;

  private $brokeTextStatus = 'Процесс был прерван';

  private $textStatus;

  private $status;

  /**
   * @var DateTime
   */
  private $timeChanged;

  private $description;

  public static function createFromJson($json)
  {
    $stdClass = json_decode($json);
    $instance = new static($stdClass->name);

    // Устанавливаем приватные свойства
    call_user_func(function() use($instance, $stdClass) {
      $instance->timeChanged = new DateTime("@".((double)$stdClass->timeChanged));
      $instance->textStatus = $stdClass->textStatus;
      $instance->status = $stdClass->status;
      $instance->description = isset($stdClass->description) ? $stdClass->description : '';
    });

    return $instance;
  }

  public function __construct($name)
  {
    $this->name = $name;
    $this->setStatus(static::NOT_RUNNING);
  }

  public function getName()
  {
    return $this->name;
  }

  public function start($textStatus)
  {
    $this->setTextStatus($textStatus);
    $this->setStatus(static::RUNNING);
  }

  public function finish($textStatus)
  {
    $this->setTextStatus($textStatus);
    $this->setStatus(static::FINISHED);
  }

  public function broke()
  {
    if( $this->isRunning() )
    {
      $this->setTextStatus($this->brokeTextStatus);
      $this->setStatus(static::BROKE);
    }
  }

  public function isRunning()
  {
    return $this->status === static::RUNNING;
  }

  public function isBraking()
  {
    return $this->status === static::BROKE;
  }

  public function setTextStatus($textStatus)
  {
    if( !empty($textStatus) )
    {
      $this->textStatus = $textStatus;
      $this->setChangedTime();
    }
  }

  /**
   * @return string
   */
  public function getTextStatus()
  {
    return $this->textStatus;
  }

  /**
   * @return DateTime
   */
  public function getChangedTime()
  {
    return $this->timeChanged;
  }

  public function jsonSerialize()
  {
    return [
      'name' => $this->name,
      'status' => $this->status,
      'textStatus' => $this->textStatus,
      'timeChanged' => $this->timeChanged->getTimestamp(),
      'timeSimple' => $this->createSimpleTime(),
      'processStatusClass' => static::class,
      'description' => $this->description,
    ];
  }

  public function setDescription($description)
  {
    $this->description = $description;
  }

  public function getDescription()
  {
    return $this->description;
  }

  protected function setStatus($status)
  {
    $this->status = $status;
    $this->setChangedTime();
  }

  private function setChangedTime()
  {
    $this->timeChanged = new DateTime('now');
  }

  private function createSimpleTime()
  {
    $current = new DateTime();
    $interval = $this->timeChanged->diff($current);
    $daysDiff = (int) $interval->format('%a');

    if( $daysDiff !== 0 )
      return $this->timeChanged->format('d.m.Y H:i:s');
    else
      return $this->timeChanged->format('H:i:s');
  }
}