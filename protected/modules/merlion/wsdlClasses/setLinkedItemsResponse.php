<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setLinkedItemsResponse
{

    /**
     * @var string $setLinkedItemsResult
     */
    protected $setLinkedItemsResult = null;

    /**
     * @param string $setLinkedItemsResult
     */
    public function __construct($setLinkedItemsResult)
    {
      $this->setLinkedItemsResult = $setLinkedItemsResult;
    }

    /**
     * @return string
     */
    public function getSetLinkedItemsResult()
    {
      return $this->setLinkedItemsResult;
    }

    /**
     * @param string $setLinkedItemsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setLinkedItemsResponse
     */
    public function setSetLinkedItemsResult($setLinkedItemsResult)
    {
      $this->setLinkedItemsResult = $setLinkedItemsResult;
      return $this;
    }

}
