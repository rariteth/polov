<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class DictionaryResult
{

    /**
     * @var string $Code
     */
    protected $Code = null;

    /**
     * @var string $Description
     */
    protected $Description = null;

    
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
     * @return \argilla\modules\merlion\api\wsdlClasses\DictionaryResult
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
     * @return \argilla\modules\merlion\api\wsdlClasses\DictionaryResult
     */
    public function setDescription($Description)
    {
      $this->Description = $Description;
      return $this;
    }

}
