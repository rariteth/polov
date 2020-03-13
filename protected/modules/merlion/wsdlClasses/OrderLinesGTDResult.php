<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class OrderLinesGTDResult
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
     * @var string $bundle_item_no
     */
    protected $bundle_item_no = null;

    /**
     * @var string $gtd_no
     */
    protected $gtd_no = null;

    /**
     * @var int $used_qty
     */
    protected $used_qty = null;

    /**
     * @var string $country
     */
    protected $country = null;

    
    public function __construct()
    {
    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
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
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
     */
    public function setItem_no($item_no)
    {
      $this->item_no = $item_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getBundle_item_no()
    {
      return $this->bundle_item_no;
    }

    /**
     * @param string $bundle_item_no
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
     */
    public function setBundle_item_no($bundle_item_no)
    {
      $this->bundle_item_no = $bundle_item_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getGtd_no()
    {
      return $this->gtd_no;
    }

    /**
     * @param string $gtd_no
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
     */
    public function setGtd_no($gtd_no)
    {
      $this->gtd_no = $gtd_no;
      return $this;
    }

    /**
     * @return int
     */
    public function getUsed_qty()
    {
      return $this->used_qty;
    }

    /**
     * @param int $used_qty
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
     */
    public function setUsed_qty($used_qty)
    {
      $this->used_qty = $used_qty;
      return $this;
    }

    /**
     * @return string
     */
    public function getCountry()
    {
      return $this->country;
    }

    /**
     * @param string $country
     * @return \argilla\modules\merlion\api\wsdlClasses\OrderLinesGTDResult
     */
    public function setCountry($country)
    {
      $this->country = $country;
      return $this;
    }

}
