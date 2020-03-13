<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getShipmentDatesResponse
{

    /**
     * @var ArrayOfShipmentDatesResult $getShipmentDatesResult
     */
    protected $getShipmentDatesResult = null;

    /**
     * @param ArrayOfShipmentDatesResult $getShipmentDatesResult
     */
    public function __construct($getShipmentDatesResult)
    {
      $this->getShipmentDatesResult = $getShipmentDatesResult;
    }

    /**
     * @return ArrayOfShipmentDatesResult
     */
    public function getGetShipmentDatesResult()
    {
      return $this->getShipmentDatesResult;
    }

    /**
     * @param ArrayOfShipmentDatesResult $getShipmentDatesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentDatesResponse
     */
    public function setGetShipmentDatesResult($getShipmentDatesResult)
    {
      $this->getShipmentDatesResult = $getShipmentDatesResult;
      return $this;
    }

}
