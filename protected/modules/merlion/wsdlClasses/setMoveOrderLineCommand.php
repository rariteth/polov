<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setMoveOrderLineCommand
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
     * @var int $operation_no
     */
    protected $operation_no = null;

    /**
     * @param string $document_no
     * @param string $item_no
     * @param int $qty
     * @param int $operation_no
     */
    public function __construct($document_no, $item_no, $qty, $operation_no)
    {
      $this->document_no = $document_no;
      $this->item_no = $item_no;
      $this->qty = $qty;
      $this->operation_no = $operation_no;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setMoveOrderLineCommand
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setMoveOrderLineCommand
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setMoveOrderLineCommand
     */
    public function setQty($qty)
    {
      $this->qty = $qty;
      return $this;
    }

    /**
     * @return int
     */
    public function getOperation_no()
    {
      return $this->operation_no;
    }

    /**
     * @param int $operation_no
     * @return \argilla\modules\merlion\api\wsdlClasses\setMoveOrderLineCommand
     */
    public function setOperation_no($operation_no)
    {
      $this->operation_no = $operation_no;
      return $this;
    }

}
