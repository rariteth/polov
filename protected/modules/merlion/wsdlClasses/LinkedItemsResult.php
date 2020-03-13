<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class LinkedItemsResult
{

    /**
     * @var string $No
     */
    protected $No = null;

    /**
     * @var string $Cust_ItemNo
     */
    protected $Cust_ItemNo = null;

    /**
     * @var string $Cust_ItemName
     */
    protected $Cust_ItemName = null;

    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\LinkedItemsResult
     */
    public function setNo($No)
    {
      $this->No = $No;
      return $this;
    }

    /**
     * @return string
     */
    public function getCust_ItemNo()
    {
      return $this->Cust_ItemNo;
    }

    /**
     * @param string $Cust_ItemNo
     * @return \argilla\modules\merlion\api\wsdlClasses\LinkedItemsResult
     */
    public function setCust_ItemNo($Cust_ItemNo)
    {
      $this->Cust_ItemNo = $Cust_ItemNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getCust_ItemName()
    {
      return $this->Cust_ItemName;
    }

    /**
     * @param string $Cust_ItemName
     * @return \argilla\modules\merlion\api\wsdlClasses\LinkedItemsResult
     */
    public function setCust_ItemName($Cust_ItemName)
    {
      $this->Cust_ItemName = $Cust_ItemName;
      return $this;
    }

}
