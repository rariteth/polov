<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

class SmsSender
{
  protected $host = 'https://www.smstraffic.ru/multi.php';

  protected $login = 'shogo';

  protected $password = 'kykejiba';

  protected $options = [
    'originator' => 'RipCurl', // 11 макс
    'max_parts' => 1,
    'rus' => 1,
  ];

  public function send($phones, $message)
  {
    $options = [
      'login' => $this->login,
      'password' => $this->password,
      'phones' => is_array($phones) ? implode(',', $phones) : $phones,
      'message' => iconv('UTF-8', 'CP1251', $message),
    ];
    $options = array_merge($options, $this->options);

    return $this->request($this->host, $options);
  }

  protected function request($url, $params)
  {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // do not verify that ssl cert is valid (it is not the case for failover server)
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 seconds
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if($error)
      throw new Exception("Не могу установить соединение с smstraffic");

    //Парсим ответ
    if( strpos($response, '<result>OK</result>') )
    {
      if( preg_match('|<sms_id>(\d+)</sms_id>|s', $response, $regs) )
        return $regs[1];
      else
        return true;
    }
    elseif( preg_match('|<description>(.+?)</description>|s', $response, $regs) )
      throw new Exception($regs[1]);
    else
      throw new Exception('failed to send sms '.$response);
  }
}