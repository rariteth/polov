<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api\elements;

class RertailCrmStoreOffer implements \JsonSerializable
{
  protected $id;

  protected $externalId;

  protected $xmlId;

  protected $stores;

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
   */
  public function setExternalId($externalId)
  {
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
  public function getStores()
  {
    return $this->stores;
  }

  /**
   * @param RertailCrmStoreRemainder $store
   */
  public function addStore($store)
  {
    $this->stores[] = $store;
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

    if( $this->stores )
      $data['stores'] = $this->stores;

    return $data;
  }
}