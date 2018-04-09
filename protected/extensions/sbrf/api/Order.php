<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\sbrf\api;

use stdClass;

class Order
{
  private $formUrl;

  private $id;

  /**
   * @param stdClass $std
   *
   * @return Order
   */
  static function createFromStd(stdClass $std)
  {
    $instance = new static();

    $instance->formUrl = $std->formUrl;
    $instance->id = $std->orderId;

    return $instance;
  }

  /**
   * @return mixed
   */
  public function getFormUrl()
  {
    return $this->formUrl;
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }
}