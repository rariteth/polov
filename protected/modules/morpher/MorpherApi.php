<?php

namespace argilla\modules\morpher;

/**
 * Class MorpherApi
 * @link http://morpher.ru/php/extension/#decl
 */
class MorpherApi
{
  //protected $url = 'http://morpher-server.home/api/';
  protected $url = 'http://morpher.shogo.ru/api/';

  /** И  или  im  именительный падеж  */
  const CASE_IM = 'im';

  /** Р  или  rod  родительный падеж */
  const CASE_ROD = 'rod';

  /** Д  или  dat  дательный падеж */
  const CASE_DAT = 'dat';

  /** В  или  vin  винительный падеж  */
  const CASE_VIN = 'vin';

  /**  Т  или  tvor  творительный падеж  */
  const CASE_TVOR = 'tvor';

  /** П  или  predl  предложный падеж без предлога  */
  const CASE_PREDL = 'predl';

  /** П_о  или  predl-o  предложный падеж с предлогом о/об/обо  */
  const CASE_PREDL_O = 'predl-o';

  /** М  или  gde  местный падеж (отвечает на вопрос где?)  */
  const CASE_GDE = 'gde';

  /**
   * Значение  Описание
   * Feminine  Женский род
   * Masculine  Мужской род
   * Animate  Одушевлённое
   * Inanimate  Неодушевлённое
   * Common  Нарицательное
   * Name  ФИО
   */
  protected static $validCaseList = [self::CASE_IM, self::CASE_ROD, self::CASE_DAT, self::CASE_VIN, self::CASE_TVOR, self::CASE_PREDL, self::CASE_PREDL_O, self::CASE_GDE];

  protected static $validInfo = [];

  protected $siteName;

  protected $token = 'Jcun4d3KW04QTiGxv2PkYqmB7nHxYuJdnqE3704';

  protected $apiCache;

  public function __construct($siteName)
  {
    $this->siteName = $siteName;
    $this->apiCache = new ApiCache();
  }

  public function inflect($word, $caseOrArray, $info = null)
  {
    $caseList = !is_array($caseOrArray) ? [$caseOrArray] : $caseOrArray;
    $this->validateCase($caseList);
    $this->validateInfo($info);

    $result = $this->getInflection($word, $caseList, $info);

    return !is_array($caseOrArray) ? reset($result) : $result;
  }

  protected function getInflection($word, $caseList, $info): array
  {
    if( extension_loaded('morpher') )
      $result = $this->inflateByModule($word, $caseList, $info);
    else
      $result = $this->inflectByApi($word, $caseList, $info);

    return $result;
  }

  protected function inflateByModule($word, $caseList, $info)
  {
    $result = [];

    foreach($caseList as $case)
    {
      if( $info )
        $result[$case] = morpher_inflect($word, $case, $info);
      else
        $result[$case] = morpher_inflect($word, $case);
    }

    return $result;
  }

  protected function inflectByApi($word, $caseList, $info)
  {
    if( !($data = $this->apiCache->get([$word, $caseList, $info])) )
    {
      $client = new \Guzzle\Http\Client();
      $request = $client->post(
        $this->url.'inflect/',
        ['Content-Type' => 'application/json'],
        json_encode([
          'word' => $word,
          'caseList' => $caseList,
          'info' => $info,
          'site' => $this->siteName,
          'sign' => $this->sign($word)
        ]),
        ['connect_timeout' => 2]
      );

      $data = [];
      try
      {
        $response = $request->send();
        $body = $response->getBody();
        $data = json_decode($body, true);
        $this->apiCache->set([$word, $caseList, $info], $data);
      }
      catch(\Exception $e)
      {
        $error = $e->getMessage();
      }
    }

    return isset($data['cases']) ? $data['cases'] : [];
  }

  protected function sign($word)
  {
    return md5($word.$this->siteName.$this->token);
  }

  protected function validateCase(array $caseLit)
  {
    array_walk($caseLit, function ($case) {
      if( !array_search($case, self::$validCaseList) )
        throw new \RuntimeException('Ошибка! Не правильно задан падеж '.$case);
    });
  }

  protected function validateInfo($info)
  {
    if( is_null($info) )
      return;

    array_walk($caseLit, function ($info) {
      if( !array_search($info, self::$validInfo) )
        throw new \RuntimeException('Ошибка! Не правильно задан параметр info = '.$info);
    });
  }
}