<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCountryResponse
{

    /**
     * @var ArrayOfDictionaryResult $getCountryResult
     */
    protected $getCountryResult = null;

    /**
     * @param ArrayOfDictionaryResult $getCountryResult
     */
    public function __construct($getCountryResult)
    {
      $this->getCountryResult = $getCountryResult;
    }

    /**
     * @return ArrayOfDictionaryResult
     */
    public function getGetCountryResult()
    {
      return $this->getCountryResult;
    }

    /**
     * @param ArrayOfDictionaryResult $getCountryResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCountryResponse
     */
    public function setGetCountryResult($getCountryResult)
    {
      $this->getCountryResult = $getCountryResult;
      return $this;
    }

}
