<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getOrderLinesResponse
{

    /**
     * @var ArrayOfOrderLinesResult $getOrderLinesResult
     */
    protected $getOrderLinesResult = null;

    /**
     * @param ArrayOfOrderLinesResult $getOrderLinesResult
     */
    public function __construct($getOrderLinesResult)
    {
      $this->getOrderLinesResult = $getOrderLinesResult;
    }

    /**
     * @return ArrayOfOrderLinesResult
     */
    public function getGetOrderLinesResult()
    {
      return $this->getOrderLinesResult;
    }

    /**
     * @param ArrayOfOrderLinesResult $getOrderLinesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getOrderLinesResponse
     */
    public function setGetOrderLinesResult($getOrderLinesResult)
    {
      $this->getOrderLinesResult = $getOrderLinesResult;
      return $this;
    }

}
