<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class EndPointDeliveryResult
{

    /**
     * @var int $ID
     */
    protected $ID = null;

    /**
     * @var string $Endpoint_address
     */
    protected $Endpoint_address = null;

    /**
     * @var string $Endpoint_contact
     */
    protected $Endpoint_contact = null;

    /**
     * @var string $ShippingAgentCode
     */
    protected $ShippingAgentCode = null;

    /**
     * @var string $City
     */
    protected $City = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return int
     */
    public function getID()
    {
      return $this->ID;
    }

    /**
     * @param int $ID
     * @return \argilla\modules\merlion\api\wsdlClasses\EndPointDeliveryResult
     */
    public function setID($ID)
    {
      $this->ID = $ID;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndpoint_address()
    {
      return $this->Endpoint_address;
    }

    /**
     * @param string $Endpoint_address
     * @return \argilla\modules\merlion\api\wsdlClasses\EndPointDeliveryResult
     */
    public function setEndpoint_address($Endpoint_address)
    {
      $this->Endpoint_address = $Endpoint_address;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndpoint_contact()
    {
      return $this->Endpoint_contact;
    }

    /**
     * @param string $Endpoint_contact
     * @return \argilla\modules\merlion\api\wsdlClasses\EndPointDeliveryResult
     */
    public function setEndpoint_contact($Endpoint_contact)
    {
      $this->Endpoint_contact = $Endpoint_contact;
      return $this;
    }

    /**
     * @return string
     */
    public function getShippingAgentCode()
    {
      return $this->ShippingAgentCode;
    }

    /**
     * @param string $ShippingAgentCode
     * @return \argilla\modules\merlion\api\wsdlClasses\EndPointDeliveryResult
     */
    public function setShippingAgentCode($ShippingAgentCode)
    {
      $this->ShippingAgentCode = $ShippingAgentCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getCity()
    {
      return $this->City;
    }

    /**
     * @param string $City
     * @return \argilla\modules\merlion\api\wsdlClasses\EndPointDeliveryResult
     */
    public function setCity($City)
    {
      $this->City = $City;
      return $this;
    }

}
