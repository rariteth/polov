<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getShipmentAgentsResponse
{

    /**
     * @var ArrayOfDictionaryResult $getShipmentAgentsResult
     */
    protected $getShipmentAgentsResult = null;

    /**
     * @param ArrayOfDictionaryResult $getShipmentAgentsResult
     */
    public function __construct($getShipmentAgentsResult)
    {
      $this->getShipmentAgentsResult = $getShipmentAgentsResult;
    }

    /**
     * @return ArrayOfDictionaryResult
     */
    public function getGetShipmentAgentsResult()
    {
      return $this->getShipmentAgentsResult;
    }

    /**
     * @param ArrayOfDictionaryResult $getShipmentAgentsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentAgentsResponse
     */
    public function setGetShipmentAgentsResult($getShipmentAgentsResult)
    {
      $this->getShipmentAgentsResult = $getShipmentAgentsResult;
      return $this;
    }

}
