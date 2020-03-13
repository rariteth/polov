<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsPropertiesResponse
{

    /**
     * @var ArrayOfItemsPropertiesResult $getItemsPropertiesResult
     */
    protected $getItemsPropertiesResult = null;

    /**
     * @param ArrayOfItemsPropertiesResult $getItemsPropertiesResult
     */
    public function __construct($getItemsPropertiesResult)
    {
      $this->getItemsPropertiesResult = $getItemsPropertiesResult;
    }

    /**
     * @return ArrayOfItemsPropertiesResult
     */
    public function getGetItemsPropertiesResult()
    {
      return $this->getItemsPropertiesResult;
    }

    /**
     * @param ArrayOfItemsPropertiesResult $getItemsPropertiesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsPropertiesResponse
     */
    public function setGetItemsPropertiesResult($getItemsPropertiesResult)
    {
      $this->getItemsPropertiesResult = $getItemsPropertiesResult;
      return $this;
    }

}
