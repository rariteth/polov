<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\component;

class ProgressProcessStatus extends ProcessStatus implements IProcessStatus
{
  protected $progressMaxValue = 100;

  protected $progressValue = 0;

  public static function createFromJson($json)
  {
    $instance = parent::createFromJson($json);
    $stdClass = json_decode($json);

    // Устанавливаем приватные свойства
    call_user_func(function() use($instance, $stdClass) {
      $instance->progressMaxValue = $stdClass->progressMaxValue;
      $instance->progressValue = $stdClass->progressValue;
    });

    return $instance;
  }

  public function setProgressMaxValue($value)
  {
    $this->progressMaxValue = $value;
  }

  public function getProgressMaxValue()
  {
    return $this->progressMaxValue;
  }

  public function setProgressValue($value)
  {
    $this->progressValue = $value;
  }

  public function getProgressValue()
  {
    return $this->progressValue;
  }

  public function jsonSerialize()
  {
    $json = parent::jsonSerialize();
    $json['progressMaxValue'] = $this->progressMaxValue;
    $json['progressValue'] = $this->progressValue;

    return $json;
  }
}