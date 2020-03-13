<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getShipmentMethodsResponse
{

    /**
     * @var ArrayOfShipmentMethodsResult $getShipmentMethodsResult
     */
    protected $getShipmentMethodsResult = null;

    /**
     * @param ArrayOfShipmentMethodsResult $getShipmentMethodsResult
     */
    public function __construct($getShipmentMethodsResult)
    {
      $this->getShipmentMethodsResult = $getShipmentMethodsResult;
    }

    /**
     * @return ArrayOfShipmentMethodsResult
     */
    public function getGetShipmentMethodsResult()
    {
      return $this->getShipmentMethodsResult;
    }

    /**
     * @param ArrayOfShipmentMethodsResult $getShipmentMethodsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentMethodsResponse
     */
    public function setGetShipmentMethodsResult($getShipmentMethodsResult)
    {
      $this->getShipmentMethodsResult = $getShipmentMethodsResult;
      return $this;
    }

}
