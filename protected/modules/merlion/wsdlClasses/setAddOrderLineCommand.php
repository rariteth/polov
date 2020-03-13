<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setAddOrderLineCommand
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var string $item_no
     */
    protected $item_no = null;

    /**
     * @var int $qty
     */
    protected $qty = null;

    /**
     * @var float $price
     */
    protected $price = null;

    /**
     * @param string $document_no
     * @param string $item_no
     * @param int $qty
     * @param float $price
     */
    public function __construct($document_no, $item_no, $qty, $price)
    {
      $this->document_no = $document_no;
      $this->item_no = $item_no;
      $this->qty = $qty;
      $this->price = $price;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setAddOrderLineCommand
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setAddOrderLineCommand
     */
    public function setItem_no($item_no)
    {
      $this->item_no = $item_no;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setAddOrderLineCommand
     */
    public function setQty($qty)
    {
      $this->qty = $qty;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setAddOrderLineCommand
     */
    public function setPrice($price)
    {
      $this->price = $price;
      return $this;
    }

}
