<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getEndPointDelivery
{

    /**
     * @var int $id
     */
    protected $id = null;

    /**
     * @var string $ShippingAgentCode
     */
    protected $ShippingAgentCode = null;

    /**
     * @param int $id
     * @param string $ShippingAgentCode
     */
    public function __construct($id, $ShippingAgentCode)
    {
      $this->id = $id;
      $this->ShippingAgentCode = $ShippingAgentCode;
    }

    /**
     * @return int
     */
    public function getId()
    {
      return $this->id;
    }

    /**
     * @param int $id
     * @return \argilla\modules\merlion\api\wsdlClasses\getEndPointDelivery
     */
    public function setId($id)
    {
      $this->id = $id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getEndPointDelivery
     */
    public function setShippingAgentCode($ShippingAgentCode)
    {
      $this->ShippingAgentCode = $ShippingAgentCode;
      return $this;
    }

}
