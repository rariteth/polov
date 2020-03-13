<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class OrderLinesResult
{

    /**
     * @var string $item_no
     */
    protected $item_no = null;

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var int $qty
     */
    protected $qty = null;

    /**
     * @var int $desire_qty
     */
    protected $desire_qty = null;

    /**
     * @var int $shipped_qty
     */
    protected $shipped_qty = null;

    /**
     * @var float $price
     */
    protected $price = null;

    /**
     * @var float $amount
     */
    protected $amount = null;

    /**
     * @var float $desire_price
     */
    protected $desire_price = null;

    /**
     * @var float $weight
     */
    protected $weight = null;

    /**
     * @var float $volume
     */
    protected $volume = null;

    /**
     * @var float $ReserveTime
     */
    protected $ReserveTime = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getItem_no()
    {
      return $this->item_no;
    }

    /**
     * @param string $item_no
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setItem_no($item_no)
    {
      $this->item_no = $item_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getDocument_no()
    {
      return $this->document_no;
    }

    /**
     * @param string $document_no
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

    /**
     * @return int
     */
    public function getQty()
    {
      return $this->qty;
    }

    /**
     * @param int $qty
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setQty($qty)
    {
      $this->qty = $qty;
      return $this;
    }

    /**
     * @return int
     */
    public function getDesire_qty()
    {
      return $this->desire_qty;
    }

    /**
     * @param int $desire_qty
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setDesire_qty($desire_qty)
    {
      $this->desire_qty = $desire_qty;
      return $this;
    }

    /**
     * @return int
     */
    public function getShipped_qty()
    {
      return $this->shipped_qty;
    }

    /**
     * @param int $shipped_qty
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setShipped_qty($shipped_qty)
    {
      $this->shipped_qty = $shipped_qty;
      return $this;
    }

    /**
     * @return float
     */
    public function getPrice()
    {
      return $this->price;
    }

    /**
     * @param float $price
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setPrice($price)
    {
      $this->price = $price;
      return $this;
    }

    /**
     * @return float
     */
    public function getAmount()
    {
      return $this->amount;
    }

    /**
     * @param float $amount
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setAmount($amount)
    {
      $this->amount = $amount;
      return $this;
    }

    /**
     * @return float
     */
    public function getDesire_price()
    {
      return $this->desire_price;
    }

    /**
     * @param float $desire_price
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setDesire_price($desire_price)
    {
      $this->desire_price = $desire_price;
      return $this;
    }

    /**
     * @return float
     */
    public function getWeight()
    {
      return $this->weight;
    }

    /**
     * @param float $weight
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setWeight($weight)
    {
      $this->weight = $weight;
      return $this;
    }

    /**
     * @return float
     */
    public function getVolume()
    {
      return $this->volume;
    }

    /**
     * @param float $volume
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setVolume($volume)
    {
      $this->volume = $volume;
      return $this;
    }

    /**
     * @return float
     */
    public function getReserveTime()
    {
      return $this->ReserveTime;
    }

    /**
     * @param float $ReserveTime
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesResult
     */
    public function setReserveTime($ReserveTime)
    {
      $this->ReserveTime = $ReserveTime;
      return $this;
    }

}
