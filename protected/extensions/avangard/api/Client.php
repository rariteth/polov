<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\avangard\api;

use Guzzle;

class Client extends \SoapClient
{
  /**
   * @param $xml
   *
   * @return string
   */
  public function registerOrder($xml)
  {
    return $this->mackRequest('https://www.avangard.ru/iacq/h2h/reg', $xml);
  }

  public function getOrderInfoByTicket($xml)
  {
    return $this->mackRequest('https://www.avangard.ru/iacq/h2h/get_order_info', $xml);
  }

  private function mackRequest($url, $xml)
  {
    $client = new Guzzle\Http\Client();
    $request = $client->post($url, null, ['xml' => $xml]);
    $response = $request->send();

    $arrayResponse = $this->parseResponse($response);

    return $arrayResponse;
  }

  /**
   * @param Guzzle\Http\Message\Response $response
   *
   * @return \SimpleXMLElement
   */
  private function parseResponse(Guzzle\Http\Message\Response $response)
  {
    if( $response->getStatusCode() !== 200 )
      throw new ResponseException('Ошибка отправки запроса в систему эквайринга', 500);

    $responseArray = $this->xmlToArray($response->getBody(true));

    if( !isset($responseArray['response_code']) )
      throw new ResponseException('Ошибка! Не возсожно разобрать ответ сервера', 500);

    if( $responseArray['response_code'] != 0 )
      throw new ResponseException($responseArray['response_message'], 500);


    return $responseArray;
  }

  private function xmlToArray($xmlResponse)
  {
    $xml = new \SimpleXMLElement($xmlResponse);
    $json = json_encode($xml);
    $array = json_decode($json, true);

    return $array;
  }
}