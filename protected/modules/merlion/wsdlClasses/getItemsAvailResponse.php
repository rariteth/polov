<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsAvailResponse
{

    /**
     * @var ArrayOfItemsAvailResult $getItemsAvailResult
     */
    protected $getItemsAvailResult = null;

    /**
     * @param ArrayOfItemsAvailResult $getItemsAvailResult
     */
    public function __construct($getItemsAvailResult)
    {
      $this->getItemsAvailResult = $getItemsAvailResult;
    }

    /**
     * @return ArrayOfItemsAvailResult
     */
    public function getGetItemsAvailResult()
    {
      return $this->getItemsAvailResult;
    }

    /**
     * @param ArrayOfItemsAvailResult $getItemsAvailResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvailResponse
     */
    public function setGetItemsAvailResult($getItemsAvailResult)
    {
      $this->getItemsAvailResult = $getItemsAvailResult;
      return $this;
    }

}
