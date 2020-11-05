<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsResult
{

    /**
     * @var string $No
     */
    protected $No = null;

    /**
     * @var string $Name
     */
    protected $Name = null;

    /**
     * @var string $Brand
     */
    protected $Brand = null;

    /**
     * @var string $Vendor_part
     */
    protected $Vendor_part = null;

    /**
     * @var string $Size
     */
    protected $Size = null;

    /**
     * @var int $EOL
     */
    protected $EOL = null;

    /**
     * @var int $Warranty
     */
    protected $Warranty = null;

    /**
     * @var float $Weight
     */
    protected $Weight = null;

    /**
     * @var float $Volume
     */
    protected $Volume = null;

    /**
     * @var int $Min_Packaged
     */
    protected $Min_Packaged = null;

    /**
     * @var string $Sales_Limit_Type
     */
    protected $Sales_Limit_Type = null;

    /**
     * @var string $GroupName1
     */
    protected $GroupName1 = null;

    /**
     * @var string $GroupName2
     */
    protected $GroupName2 = null;

    /**
     * @var string $GroupName3
     */
    protected $GroupName3 = null;

    /**
     * @var string $GroupCode1
     */
    protected $GroupCode1 = null;

    /**
     * @var string $GroupCode2
     */
    protected $GroupCode2 = null;

    /**
     * @var string $GroupCode3
     */
    protected $GroupCode3 = null;

    /**
     * @var int $IsBundle
     */
    protected $IsBundle = null;

    /**
     * @var string $ActionDesc
     */
    protected $ActionDesc = null;

    /**
     * @var string $ActionWWW
     */
    protected $ActionWWW = null;

    /**
     * @var string $Last_time_modified
     */
    protected $Last_time_modified = null;

    /**
     * @var string $VAT
     */
    protected $VAT = null;

    /**
     * @var int $IsNew
     */
    protected $IsNew = null;

    protected $requestCategoryId = null;

  /**
   * @return null
   */
  public function getRequestCategoryId()
  {
    return $this->requestCategoryId;
  }

  /**
   * @param null $requestCategoryId
   *
   * @return ItemsResult
   */
  public function setRequestCategoryId($requestCategoryId)
  {
    $this->requestCategoryId = $requestCategoryId;

    return $this;
  }
    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setNo($No)
    {
      $this->No = $No;
      return $this;
    }

    /**
     * @return string
     */
    public function getName()
    {
      return $this->Name;
    }

    /**
     * @param string $Name
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setName($Name)
    {
      $this->Name = $Name;
      return $this;
    }

    /**
     * @return string
     */
    public function getBrand()
    {
      return $this->Brand;
    }

    /**
     * @param string $Brand
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setBrand($Brand)
    {
      $this->Brand = $Brand;
      return $this;
    }

    /**
     * @return string
     */
    public function getVendor_part()
    {
      return $this->Vendor_part;
    }

    /**
     * @param string $Vendor_part
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setVendor_part($Vendor_part)
    {
      $this->Vendor_part = $Vendor_part;
      return $this;
    }

    /**
     * @return string
     */
    public function getSize()
    {
      return $this->Size;
    }

    /**
     * @param string $Size
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setSize($Size)
    {
      $this->Size = $Size;
      return $this;
    }

    /**
     * @return int
     */
    public function getEOL()
    {
      return $this->EOL;
    }

    /**
     * @param int $EOL
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setEOL($EOL)
    {
      $this->EOL = $EOL;
      return $this;
    }

    /**
     * @return int
     */
    public function getWarranty()
    {
      return $this->Warranty;
    }

    /**
     * @param int $Warranty
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setWarranty($Warranty)
    {
      $this->Warranty = $Warranty;
      return $this;
    }

    /**
     * @return float
     */
    public function getWeight()
    {
      return $this->Weight;
    }

    /**
     * @param float $Weight
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setWeight($Weight)
    {
      $this->Weight = $Weight;
      return $this;
    }

    /**
     * @return float
     */
    public function getVolume()
    {
      return $this->Volume;
    }

    /**
     * @param float $Volume
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setVolume($Volume)
    {
      $this->Volume = $Volume;
      return $this;
    }

    /**
     * @return int
     */
    public function getMin_Packaged()
    {
      return $this->Min_Packaged;
    }

    /**
     * @param int $Min_Packaged
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setMin_Packaged($Min_Packaged)
    {
      $this->Min_Packaged = $Min_Packaged;
      return $this;
    }

    /**
     * @return string
     */
    public function getSales_Limit_Type()
    {
      return $this->Sales_Limit_Type;
    }

    /**
     * @param string $Sales_Limit_Type
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setSales_Limit_Type($Sales_Limit_Type)
    {
      $this->Sales_Limit_Type = $Sales_Limit_Type;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupName1()
    {
      return $this->GroupName1;
    }

    /**
     * @param string $GroupName1
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupName1($GroupName1)
    {
      $this->GroupName1 = $GroupName1;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupName2()
    {
      return $this->GroupName2;
    }

    /**
     * @param string $GroupName2
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupName2($GroupName2)
    {
      $this->GroupName2 = $GroupName2;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupName3()
    {
      return $this->GroupName3;
    }

    /**
     * @param string $GroupName3
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupName3($GroupName3)
    {
      $this->GroupName3 = $GroupName3;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupCode1()
    {
      return $this->GroupCode1;
    }

    /**
     * @param string $GroupCode1
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupCode1($GroupCode1)
    {
      $this->GroupCode1 = $GroupCode1;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupCode2()
    {
      return $this->GroupCode2;
    }

    /**
     * @param string $GroupCode2
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupCode2($GroupCode2)
    {
      $this->GroupCode2 = $GroupCode2;
      return $this;
    }

    /**
     * @return string
     */
    public function getGroupCode3()
    {
      return $this->GroupCode3;
    }

    /**
     * @param string $GroupCode3
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setGroupCode3($GroupCode3)
    {
      $this->GroupCode3 = $GroupCode3;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsBundle()
    {
      return $this->IsBundle;
    }

    /**
     * @param int $IsBundle
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setIsBundle($IsBundle)
    {
      $this->IsBundle = $IsBundle;
      return $this;
    }

    /**
     * @return string
     */
    public function getActionDesc()
    {
      return $this->ActionDesc;
    }

    /**
     * @param string $ActionDesc
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setActionDesc($ActionDesc)
    {
      $this->ActionDesc = $ActionDesc;
      return $this;
    }

    /**
     * @return string
     */
    public function getActionWWW()
    {
      return $this->ActionWWW;
    }

    /**
     * @param string $ActionWWW
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setActionWWW($ActionWWW)
    {
      $this->ActionWWW = $ActionWWW;
      return $this;
    }

    /**
     * @return string
     */
    public function getLast_time_modified()
    {
      return $this->Last_time_modified;
    }

    /**
     * @param string $Last_time_modified
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setLast_time_modified($Last_time_modified)
    {
      $this->Last_time_modified = $Last_time_modified;
      return $this;
    }

    /**
     * @return string
     */
    public function getVAT()
    {
      return $this->VAT;
    }

    /**
     * @param string $VAT
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setVAT($VAT)
    {
      $this->VAT = $VAT;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsNew()
    {
      return $this->IsNew;
    }

    /**
     * @param int $IsNew
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsResult
     */
    public function setIsNew($IsNew)
    {
      $this->IsNew = $IsNew;
      return $this;
    }

}
