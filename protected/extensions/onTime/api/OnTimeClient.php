<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;

use argilla\ext\onTime\OnTimeConfig;
use SoapClient, CException, stdClass;

/**
 * Class OnTimeClient
 * @package argilla\ext\onTime\api
 * @method stdClass DC(array $parameters);
 * @method stdClass GetAllCities(array $parameters);
 * @method stdClass CDEK_GetPVZ(array $parameters);
 * http://cloudwms.redirectme.net:33332/deliverycalc.asmx?op=DC
 */
class OnTimeClient extends SoapClient
{
  const WSDL_DELIVERY_CALC = 'http://cloudwms.redirectme.net:33332/DeliveryCalc.asmx?WSDL&op=DC';

  /**
   * @var OnTimeConfig
   */
  private $config;

  public function __construct($wsdl = self::WSDL_DELIVERY_CALC, $options = [])
  {
    parent::__construct($wsdl, $options);
  }

  public function setConfig(OnTimeConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @param $fiasCode
   * @param $weight - кг
   * @param $width - cм
   * @param $height - cм
   * @param $length  - cм
   * @param $declared
   * @param $sumToPay
   *
   * @return stdClass
   * @throws CException
   */
  public function calcDeliveryByFias($fiasCode, $weight, $width, $height, $length, $declared, $sumToPay)
  {
    $params = [
      'User' => $this->config->getUser(),
      'Pass' => $this->config->getToken(),
      'AOGUID' => $fiasCode ,
      'Weight' => $weight ,
      'Width' => $width,
      'Height' => $height,
      'Length' => $length,
      'Declared' => $declared ,
      'SumToPay' => $sumToPay ,
    ];

    $result = $this->DC($params);

    if( !empty($result->Error) )
    {
      throw new CException($result->Error);
    }

    return $result;
  }

  /**
   * @return stdClass
   * @throws CException
   */
  public function getCityList()
  {
    $result = $this->GetAllCities([]);

    if( !empty($result->Error) )
    {
      throw new CException($result->Error);
    }

    return $result;
  }

  /**
   * @return stdClass
   * @throws CException
   */
  public function getPickPointList()
  {
    $result = $this->CDEK_GetPVZ([]);

    if( !empty($result->Error) )
    {
      throw new CException($result->Error);
    }

    return $result;
  }
}