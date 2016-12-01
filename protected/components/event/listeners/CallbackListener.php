<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CallbackListener extends \League\Event\AbstractListener
{

  public function handle(\League\Event\EventInterface $event, $callback = null)
  {
    $phone = preg_replace('/[^0-9]/', '', $callback->phone);
    if(is_string($phone) && strlen($phone) > 10)
      $phone = substr($phone, 1);
    else
      return false;

    try
    {
      $client = new \GuzzleHttp\Client([
        'base_uri' => 'http://sip.sportiv.ru',
      ]);
      $response = $client->request('GET', 'webcall.php', ['query' => ['num' => $phone]]);
    }
    catch (Exception $e)
    {
      return false;
    }
  }
}