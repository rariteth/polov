<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getShipmentDates
{

    /**
     * @var string $code
     */
    protected $code = null;

    /**
     * @var string $ShipmentMethodCode
     */
    protected $ShipmentMethodCode = null;

    /**
     * @param string $code
     * @param string $ShipmentMethodCode
     */
    public function __construct($code, $ShipmentMethodCode)
    {
      $this->code = $code;
      $this->ShipmentMethodCode = $ShipmentMethodCode;
    }

    /**
     * @return string
     */
    public function getCode()
    {
      return $this->code;
    }

    /**
     * @param string $code
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentDates
     */
    public function setCode($code)
    {
      $this->code = $code;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipmentMethodCode()
    {
      return $this->ShipmentMethodCode;
    }

    /**
     * @param string $ShipmentMethodCode
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentDates
     */
    public function setShipmentMethodCode($ShipmentMethodCode)
    {
      $this->ShipmentMethodCode = $ShipmentMethodCode;
      return $this;
    }

}
