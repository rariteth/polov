<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getEndPointDeliveryResponse
{

    /**
     * @var ArrayOfEndPointDeliveryResult $getEndPointDeliveryResult
     */
    protected $getEndPointDeliveryResult = null;

    /**
     * @param ArrayOfEndPointDeliveryResult $getEndPointDeliveryResult
     */
    public function __construct($getEndPointDeliveryResult)
    {
      $this->getEndPointDeliveryResult = $getEndPointDeliveryResult;
    }

    /**
     * @return ArrayOfEndPointDeliveryResult
     */
    public function getGetEndPointDeliveryResult()
    {
      return $this->getEndPointDeliveryResult;
    }

    /**
     * @param ArrayOfEndPointDeliveryResult $getEndPointDeliveryResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getEndPointDeliveryResponse
     */
    public function setGetEndPointDeliveryResult($getEndPointDeliveryResult)
    {
      $this->getEndPointDeliveryResult = $getEndPointDeliveryResult;
      return $this;
    }

}
