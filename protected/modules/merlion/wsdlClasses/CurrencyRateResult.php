<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class CurrencyRateResult
{

    /**
     * @var string $Code
     */
    protected $Code = null;

    /**
     * @var string $Date
     */
    protected $Date = null;

    /**
     * @var float $ExchangeRate
     */
    protected $ExchangeRate = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getCode()
    {
      return $this->Code;
    }

    /**
     * @param string $Code
     * @return \argilla\modules\merlion\api\wsdlClasses\CurrencyRateResult
     */
    public function setCode($Code)
    {
      $this->Code = $Code;
      return $this;
    }

    /**
     * @return string
     */
    public function getDate()
    {
      return $this->Date;
    }

    /**
     * @param string $Date
     * @return \argilla\modules\merlion\api\wsdlClasses\CurrencyRateResult
     */
    public function setDate($Date)
    {
      $this->Date = $Date;
      return $this;
    }

    /**
     * @return float
     */
    public function getExchangeRate()
    {
      return $this->ExchangeRate;
    }

    /**
     * @param float $ExchangeRate
     * @return \argilla\modules\merlion\api\wsdlClasses\CurrencyRateResult
     */
    public function setExchangeRate($ExchangeRate)
    {
      $this->ExchangeRate = $ExchangeRate;
      return $this;
    }

}
