<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getOrderLinesGTDResponse
{

    /**
     * @var ArrayOfOrderLinesGTDResult $getOrderLinesGTDResult
     */
    protected $getOrderLinesGTDResult = null;

    /**
     * @param ArrayOfOrderLinesGTDResult $getOrderLinesGTDResult
     */
    public function __construct($getOrderLinesGTDResult)
    {
      $this->getOrderLinesGTDResult = $getOrderLinesGTDResult;
    }

    /**
     * @return ArrayOfOrderLinesGTDResult
     */
    public function getGetOrderLinesGTDResult()
    {
      return $this->getOrderLinesGTDResult;
    }

    /**
     * @param ArrayOfOrderLinesGTDResult $getOrderLinesGTDResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getOrderLinesGTDResponse
     */
    public function setGetOrderLinesGTDResult($getOrderLinesGTDResult)
    {
      $this->getOrderLinesGTDResult = $getOrderLinesGTDResult;
      return $this;
    }

}
