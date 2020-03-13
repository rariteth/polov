<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api\elements;

class Prices implements \JsonSerializable
{
  protected $id;

  protected $externalId;

  protected $xmlId;

  protected $site;

  protected $prices;

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }

  /**
   * @return mixed
   */
  public function getExternalId()
  {
    return $this->externalId;
  }

  /**
   * @param mixed $externalId
   * @url https://help.retailcrm.ru/Developers/ApiVersion5#post--api-v5-store-inventories-upload
   */
  public function setExternalId($externalId)
  {
    if( empty($this->site) )
    {
      throw new \RuntimeException('Для работы обновления цен через externalId нужно указать site (Требование API RetailCRM)!');
    }
    $this->externalId = $externalId;
  }

  /**
   * @return mixed
   */
  public function getXmlId()
  {
    return $this->xmlId;
  }

  /**
   * @param mixed $xmlId
   */
  public function setXmlId($xmlId)
  {
    $this->xmlId = $xmlId;
  }

  /**
   * @return mixed
   */
  public function getPrices()
  {
    return $this->prices;
  }

  public function addPrice($price, $code)
  {
    $this->prices[] = [
      'price' => floatval($price),
      'code' => $code
    ];
  }

  /**
   * @param mixed $site
   */
  public function setSite($site)
  {
    $this->site = $site;
  }

  function jsonSerialize()
  {
    $data = [];

    if( $this->id )
      $data['id'] = $this->id;

    if( $this->externalId )
      $data['externalId'] = $this->externalId;

    if( $this->xmlId )
      $data['xmlId'] = $this->xmlId;

    if( $this->site )
      $data['site'] = $this->site;

    if( $this->prices )
      $data['prices'] = $this->prices;

    return $data;
  }
}