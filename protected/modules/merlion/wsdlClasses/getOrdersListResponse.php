<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getOrdersListResponse
{

    /**
     * @var ArrayOfOrdersListResult $getOrdersListResult
     */
    protected $getOrdersListResult = null;

    /**
     * @param ArrayOfOrdersListResult $getOrdersListResult
     */
    public function __construct($getOrdersListResult)
    {
      $this->getOrdersListResult = $getOrdersListResult;
    }

    /**
     * @return ArrayOfOrdersListResult
     */
    public function getGetOrdersListResult()
    {
      return $this->getOrdersListResult;
    }

    /**
     * @param ArrayOfOrdersListResult $getOrdersListResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getOrdersListResponse
     */
    public function setGetOrdersListResult($getOrdersListResult)
    {
      $this->getOrdersListResult = $getOrdersListResult;
      return $this;
    }

}
