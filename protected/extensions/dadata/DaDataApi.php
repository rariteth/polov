<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\dadata;

use Arr;

class DaDataApi
{
  /**
   * @var DaDataConfig
   */
  private $config;

  public function __construct(DaDataConfig $config)
  {
    $this->config = $config;
  }

  public function getByIp($ip)
  {
    $url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/detectAddressByIp?ip='.$ip;
    $client = new \Guzzle\Http\Client();
    $headers = [
      'Accept' => 'application/json',
      'Authorization' => 'Token '.$this->config->getToken(),
      'Origin' => $this->config->getHost(),
      'Referer' => $this->config->getHost().'/',
    ];
    $request = $client->createRequest('GET', $url, $headers)->send();

    if( !$request->isError() )
    {
      return $request->json()['location']['data'];
    }

    return null;
  }

  public function getByAddress($address)
  {
    if( $suggestions = $this->getSuggestionsByAddress($address, 1) )
      return Arr::reset($suggestions)['data'];

    return null;
  }

  public function getById($id)
  {
    $url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/address';
    $client = new \Guzzle\Http\Client();
    $headers = [
      'Accept' => 'application/json',
      'Authorization' => 'Token '.$this->config->getToken(),
      'Content-Type' => 'application/json',
      'Origin' => $this->config->getHost(),
      'Referer' => $this->config->getHost().'/',
    ];

    $query = json_encode([
      "query" => $id
    ]);

    $request = $client->createRequest('POST', $url, $headers, $query)->send();

    if( !$request->isError() )
    {
      return Arr::reset($request->json()['suggestions'])['data'];
    }

    return null;
  }

  public function getSuggestionsByAddress($address, $count)
  {
    $url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address';
    $client = new \Guzzle\Http\Client();
    $headers = [
      'Accept' => 'application/json',
      'Authorization' => 'Token '.$this->config->getToken(),
      'Content-Type' => 'application/json',
      'Origin' => $this->config->getHost(),
      'Referer' => $this->config->getHost().'/',
    ];

    $query = json_encode([
      "query" => $address, "count" => $count
    ]);

    $request = $client->createRequest('POST', $url, $headers, $query)->send();

    if( !$request->isError() )
    {
      return $request->json()['suggestions'];
    }

    return null;
  }
}