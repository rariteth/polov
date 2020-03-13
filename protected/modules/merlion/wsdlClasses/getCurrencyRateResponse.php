<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCurrencyRateResponse
{

    /**
     * @var ArrayOfCurrencyRateResult $getCurrencyRateResult
     */
    protected $getCurrencyRateResult = null;

    /**
     * @param ArrayOfCurrencyRateResult $getCurrencyRateResult
     */
    public function __construct($getCurrencyRateResult)
    {
      $this->getCurrencyRateResult = $getCurrencyRateResult;
    }

    /**
     * @return ArrayOfCurrencyRateResult
     */
    public function getGetCurrencyRateResult()
    {
      return $this->getCurrencyRateResult;
    }

    /**
     * @param ArrayOfCurrencyRateResult $getCurrencyRateResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCurrencyRateResponse
     */
    public function setGetCurrencyRateResult($getCurrencyRateResult)
    {
      $this->getCurrencyRateResult = $getCurrencyRateResult;
      return $this;
    }

}
