<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process;
use argilla\core\process\component\ProgressProcessStatus;

/**
 * Class ProgressProcess - Создавать процесс нужно как singleton ProgressProcess::getInstance()
 * @method ProgressProcess static getInstance($name)
 */
class ProgressProcess extends Process
{
  protected $flushSize = 10;

  protected $processStatusClass = ProgressProcessStatus::class;

  /** @var ProgressProcessStatus */
  protected $processStatus;

  public function start($textStatus = '')
  {
    $this->processStatus->setProgressValue(0);
    parent::start($textStatus);
  }

  public function increaseProgress($increaseSize = 1)
  {
    $this->setProgressValue($this->processStatus->getProgressValue() + $increaseSize);
  }

  public function setProgressValue($value)
  {
    $this->processStatus->setProgressValue($value);
    if($this->processStatus->getProgressValue() % $this->flushSize == 0 || $this->processStatus->getProgressValue() == $this->processStatus->getProgressMaxValue() )
      $this->storage->commit();
  }

  public function setProgressMaxValue($value)
  {
    $this->processStatus->setProgressMaxValue($value);
    $this->storage->commit();
  }

  /**
   * @param $size - маленкие значения могут тормозить процесс
   */
  public function setFlushSize($size)
  {
    $this->flushSize = $size;
  }
}