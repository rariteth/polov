<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsResponse
{

    /**
     * @var ArrayOfItemsResult $getItemsResult
     */
    protected $getItemsResult = null;

    /**
     * @param ArrayOfItemsResult $getItemsResult
     */
    public function __construct($getItemsResult)
    {
      $this->getItemsResult = $getItemsResult;
    }

    /**
     * @return ArrayOfItemsResult
     */
    public function getGetItemsResult()
    {
      return $this->getItemsResult;
    }

    /**
     * @param ArrayOfItemsResult $getItemsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsResponse
     */
    public function setGetItemsResult($getItemsResult)
    {
      $this->getItemsResult = $getItemsResult;
      return $this;
    }

}
