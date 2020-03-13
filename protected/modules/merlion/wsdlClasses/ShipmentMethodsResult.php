<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ShipmentMethodsResult
{

    /**
     * @var string $Code
     */
    protected $Code = null;

    /**
     * @var string $Description
     */
    protected $Description = null;

    /**
     * @var int $IsDefault
     */
    protected $IsDefault = null;

    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\ShipmentMethodsResult
     */
    public function setCode($Code)
    {
      $this->Code = $Code;
      return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
      return $this->Description;
    }

    /**
     * @param string $Description
     * @return \argilla\modules\merlion\api\wsdlClasses\ShipmentMethodsResult
     */
    public function setDescription($Description)
    {
      $this->Description = $Description;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsDefault()
    {
      return $this->IsDefault;
    }

    /**
     * @param int $IsDefault
     * @return \argilla\modules\merlion\api\wsdlClasses\ShipmentMethodsResult
     */
    public function setIsDefault($IsDefault)
    {
      $this->IsDefault = $IsDefault;
      return $this;
    }

}
