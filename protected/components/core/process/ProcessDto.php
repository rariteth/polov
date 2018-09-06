<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\process;

class ProcessDto
{
  /** @var string */
  public $status;

  /** @var string */
  public $textStatus;

  /** @var \DateTime */
  public $date;

  /**
   * @param string $json
   *
   * @return ProcessDto
   */
  public static function createFromJson($json)
  {
    $stdObj = json_decode($json);
    $instance = new static();
    $instance->textStatus = $stdObj->textStatus;
    $instance->status = $stdObj->status;
    $instance->date = new \DateTime($stdObj->date);

    return $instance;
  }
}