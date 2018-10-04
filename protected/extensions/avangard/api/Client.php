<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\avangard\api;

class Client extends \SoapClient
{
  public function registerOrderAndGetTicket($parameters)
  {
    $result = parent::regOrderOperation($parameters);

    if( $result->order_response->response_code != 0 )
      throw new ResponseException($result->order_response->response_message, $result->order_response->response_code);


    return $result->order_response->ticket;
  }
}