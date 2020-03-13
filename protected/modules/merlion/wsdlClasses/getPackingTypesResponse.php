<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getPackingTypesResponse
{

    /**
     * @var ArrayOfDictionaryResult $getPackingTypesResult
     */
    protected $getPackingTypesResult = null;

    /**
     * @param ArrayOfDictionaryResult $getPackingTypesResult
     */
    public function __construct($getPackingTypesResult)
    {
      $this->getPackingTypesResult = $getPackingTypesResult;
    }

    /**
     * @return ArrayOfDictionaryResult
     */
    public function getGetPackingTypesResult()
    {
      return $this->getPackingTypesResult;
    }

    /**
     * @param ArrayOfDictionaryResult $getPackingTypesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getPackingTypesResponse
     */
    public function setGetPackingTypesResult($getPackingTypesResult)
    {
      $this->getPackingTypesResult = $getPackingTypesResult;
      return $this;
    }

}
