<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getContractsResponse
{

    /**
     * @var ArrayOfContractsResult $getContractsResult
     */
    protected $getContractsResult = null;

    /**
     * @param ArrayOfContractsResult $getContractsResult
     */
    public function __construct($getContractsResult)
    {
      $this->getContractsResult = $getContractsResult;
    }

    /**
     * @return ArrayOfContractsResult
     */
    public function getGetContractsResult()
    {
      return $this->getContractsResult;
    }

    /**
     * @param ArrayOfContractsResult $getContractsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getContractsResponse
     */
    public function setGetContractsResult($getContractsResult)
    {
      $this->getContractsResult = $getContractsResult;
      return $this;
    }

}
