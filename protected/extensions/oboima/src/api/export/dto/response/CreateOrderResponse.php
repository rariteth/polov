<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\export\dto\response;

class CreateOrderResponse extends \stdClass
{
  /**
   * @var string номер заказа в 1С
   */
  public $return;
}