<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getLinkedItemsResponse
{

    /**
     * @var ArrayOfLinkedItemsResult $getLinkedItemsResult
     */
    protected $getLinkedItemsResult = null;

    /**
     * @param ArrayOfLinkedItemsResult $getLinkedItemsResult
     */
    public function __construct($getLinkedItemsResult)
    {
      $this->getLinkedItemsResult = $getLinkedItemsResult;
    }

    /**
     * @return ArrayOfLinkedItemsResult
     */
    public function getGetLinkedItemsResult()
    {
      return $this->getLinkedItemsResult;
    }

    /**
     * @param ArrayOfLinkedItemsResult $getLinkedItemsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getLinkedItemsResponse
     */
    public function setGetLinkedItemsResult($getLinkedItemsResult)
    {
      $this->getLinkedItemsResult = $getLinkedItemsResult;
      return $this;
    }

}
