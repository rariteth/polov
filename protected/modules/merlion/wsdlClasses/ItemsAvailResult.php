<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsAvailResult
{

    /**
     * @var string $No
     */
    protected $No = null;

    /**
     * @var float $PriceClient
     */
    protected $PriceClient = null;

    /**
     * @var float $PriceClient_RG
     */
    protected $PriceClient_RG = null;

    /**
     * @var float $PriceClient_MSK
     */
    protected $PriceClient_MSK = null;

    /**
     * @var int $AvailableClient
     */
    protected $AvailableClient = null;

    /**
     * @var int $AvailableClient_RG
     */
    protected $AvailableClient_RG = null;

    /**
     * @var int $AvailableClient_MSK
     */
    protected $AvailableClient_MSK = null;

    /**
     * @var int $AvailableExpected
     */
    protected $AvailableExpected = null;

    /**
     * @var int $AvailableExpectedNext
     */
    protected $AvailableExpectedNext = null;

    /**
     * @var string $DateExpectedNext
     */
    protected $DateExpectedNext = null;

    /**
     * @var float $RRP
     */
    protected $RRP = null;

    /**
     * @var string $RRP_Date
     */
    protected $RRP_Date = null;

    /**
     * @var float $PriceClientRUB
     */
    protected $PriceClientRUB = null;

    /**
     * @var float $PriceClientRUB_RG
     */
    protected $PriceClientRUB_RG = null;

    /**
     * @var float $PriceClientRUB_MSK
     */
    protected $PriceClientRUB_MSK = null;

    /**
     * @var int $Online_Reserve
     */
    protected $Online_Reserve = null;

    /**
     * @var float $ReserveCost
     */
    protected $ReserveCost = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getNo()
    {
      return $this->No;
    }

    /**
     * @param string $No
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setNo($No)
    {
      $this->No = $No;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClient()
    {
      return $this->PriceClient;
    }

    /**
     * @param float $PriceClient
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClient($PriceClient)
    {
      $this->PriceClient = $PriceClient;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClient_RG()
    {
      return $this->PriceClient_RG;
    }

    /**
     * @param float $PriceClient_RG
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClient_RG($PriceClient_RG)
    {
      $this->PriceClient_RG = $PriceClient_RG;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClient_MSK()
    {
      return $this->PriceClient_MSK;
    }

    /**
     * @param float $PriceClient_MSK
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClient_MSK($PriceClient_MSK)
    {
      $this->PriceClient_MSK = $PriceClient_MSK;
      return $this;
    }

    /**
     * @return int
     */
    public function getAvailableClient()
    {
      return $this->AvailableClient;
    }

    /**
     * @param int $AvailableClient
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setAvailableClient($AvailableClient)
    {
      $this->AvailableClient = $AvailableClient;
      return $this;
    }

    /**
     * @return int
     */
    public function getAvailableClient_RG()
    {
      return $this->AvailableClient_RG;
    }

    /**
     * @param int $AvailableClient_RG
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setAvailableClient_RG($AvailableClient_RG)
    {
      $this->AvailableClient_RG = $AvailableClient_RG;
      return $this;
    }

    /**
     * @return int
     */
    public function getAvailableClient_MSK()
    {
      return $this->AvailableClient_MSK;
    }

    /**
     * @param int $AvailableClient_MSK
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setAvailableClient_MSK($AvailableClient_MSK)
    {
      $this->AvailableClient_MSK = $AvailableClient_MSK;
      return $this;
    }

    /**
     * @return int
     */
    public function getAvailableExpected()
    {
      return $this->AvailableExpected;
    }

    /**
     * @param int $AvailableExpected
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setAvailableExpected($AvailableExpected)
    {
      $this->AvailableExpected = $AvailableExpected;
      return $this;
    }

    /**
     * @return int
     */
    public function getAvailableExpectedNext()
    {
      return $this->AvailableExpectedNext;
    }

    /**
     * @param int $AvailableExpectedNext
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setAvailableExpectedNext($AvailableExpectedNext)
    {
      $this->AvailableExpectedNext = $AvailableExpectedNext;
      return $this;
    }

    /**
     * @return string
     */
    public function getDateExpectedNext()
    {
      return $this->DateExpectedNext;
    }

    /**
     * @param string $DateExpectedNext
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setDateExpectedNext($DateExpectedNext)
    {
      $this->DateExpectedNext = $DateExpectedNext;
      return $this;
    }

    /**
     * @return float
     */
    public function getRRP()
    {
      return $this->RRP;
    }

    /**
     * @param float $RRP
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setRRP($RRP)
    {
      $this->RRP = $RRP;
      return $this;
    }

    /**
     * @return string
     */
    public function getRRP_Date()
    {
      return $this->RRP_Date;
    }

    /**
     * @param string $RRP_Date
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setRRP_Date($RRP_Date)
    {
      $this->RRP_Date = $RRP_Date;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClientRUB()
    {
      return $this->PriceClientRUB;
    }

    /**
     * @param float $PriceClientRUB
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClientRUB($PriceClientRUB)
    {
      $this->PriceClientRUB = $PriceClientRUB;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClientRUB_RG()
    {
      return $this->PriceClientRUB_RG;
    }

    /**
     * @param float $PriceClientRUB_RG
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClientRUB_RG($PriceClientRUB_RG)
    {
      $this->PriceClientRUB_RG = $PriceClientRUB_RG;
      return $this;
    }

    /**
     * @return float
     */
    public function getPriceClientRUB_MSK()
    {
      return $this->PriceClientRUB_MSK;
    }

    /**
     * @param float $PriceClientRUB_MSK
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setPriceClientRUB_MSK($PriceClientRUB_MSK)
    {
      $this->PriceClientRUB_MSK = $PriceClientRUB_MSK;
      return $this;
    }

    /**
     * @return int
     */
    public function getOnline_Reserve()
    {
      return $this->Online_Reserve;
    }

    /**
     * @param int $Online_Reserve
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setOnline_Reserve($Online_Reserve)
    {
      $this->Online_Reserve = $Online_Reserve;
      return $this;
    }

    /**
     * @return float
     */
    public function getReserveCost()
    {
      return $this->ReserveCost;
    }

    /**
     * @param float $ReserveCost
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult
     */
    public function setReserveCost($ReserveCost)
    {
      $this->ReserveCost = $ReserveCost;
      return $this;
    }

}
