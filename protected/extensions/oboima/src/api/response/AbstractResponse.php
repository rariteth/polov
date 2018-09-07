<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\response;

abstract class AbstractResponse implements IResponse
{
  const STATUS_ERROR = 'error';

  const STATUS_SUCCESS = 'success';

  protected $status = 'error';

  protected $message = '';

  protected $attributes = [];

  public function success($message = '')
  {
    if (is_array($message))
      $message = implode(', ', $message);

    $this->message = $message;
    $this->status = self::STATUS_SUCCESS;
  }

  public function error($message = '')
  {
    if (is_array($message))
      $message = implode(', ', $message);

    $this->message = $message;
    $this->status = self::STATUS_ERROR;
  }

  public function addAttribute($name, $value)
  {
    $this->attributes[$name] = $value;
  }

  abstract public function build();

  abstract public function render();
}