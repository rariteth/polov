<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsPropertiesResult
{

    /**
     * @var string $No
     */
    protected $No = null;

    /**
     * @var int $PropertyID
     */
    protected $PropertyID = null;

    /**
     * @var string $PropertyName
     */
    protected $PropertyName = null;

    /**
     * @var int $Sorting
     */
    protected $Sorting = null;

    /**
     * @var string $Value
     */
    protected $Value = null;

    /**
     * @var string $Measure_Name
     */
    protected $Measure_Name = null;

    /**
     * @var string $Last_time_modified
     */
    protected $Last_time_modified = null;

    /**
     * @var string $Section_Id
     */
    protected $Section_Id = null;

    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setNo($No)
    {
      $this->No = $No;
      return $this;
    }

    /**
     * @return int
     */
    public function getPropertyID()
    {
      return $this->PropertyID;
    }

    /**
     * @param int $PropertyID
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setPropertyID($PropertyID)
    {
      $this->PropertyID = $PropertyID;
      return $this;
    }

    /**
     * @return string
     */
    public function getPropertyName()
    {
      return $this->PropertyName;
    }

    /**
     * @param string $PropertyName
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setPropertyName($PropertyName)
    {
      $this->PropertyName = $PropertyName;
      return $this;
    }

    /**
     * @return int
     */
    public function getSorting()
    {
      return $this->Sorting;
    }

    /**
     * @param int $Sorting
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setSorting($Sorting)
    {
      $this->Sorting = $Sorting;
      return $this;
    }

    /**
     * @return string
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param string $Value
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

    /**
     * @return string
     */
    public function getMeasure_Name()
    {
      return $this->Measure_Name;
    }

    /**
     * @param string $Measure_Name
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setMeasure_Name($Measure_Name)
    {
      $this->Measure_Name = $Measure_Name;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setLast_time_modified($Last_time_modified)
    {
      $this->Last_time_modified = $Last_time_modified;
      return $this;
    }

    /**
     * @return string
     */
    public function getSection_Id()
    {
      return $this->Section_Id;
    }

    /**
     * @param string $Section_Id
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult
     */
    public function setSection_Id($Section_Id)
    {
      $this->Section_Id = $Section_Id;
      return $this;
    }

}
