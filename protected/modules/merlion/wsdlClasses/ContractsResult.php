<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ContractsResult
{

    /**
     * @var string $Id
     */
    protected $Id = null;

    /**
     * @var string $Description
     */
    protected $Description = null;

    /**
     * @var string $CounterAgentCode
     */
    protected $CounterAgentCode = null;

    /**
     * @var string $DefaultContract
     */
    protected $DefaultContract = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getId()
    {
      return $this->Id;
    }

    /**
     * @param string $Id
     * @return \argilla\modules\merlion\api\wsdlClasses\ContractsResult
     */
    public function setId($Id)
    {
      $this->Id = $Id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\ContractsResult
     */
    public function setDescription($Description)
    {
      $this->Description = $Description;
      return $this;
    }

    /**
     * @return string
     */
    public function getCounterAgentCode()
    {
      return $this->CounterAgentCode;
    }

    /**
     * @param string $CounterAgentCode
     * @return \argilla\modules\merlion\api\wsdlClasses\ContractsResult
     */
    public function setCounterAgentCode($CounterAgentCode)
    {
      $this->CounterAgentCode = $CounterAgentCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getDefaultContract()
    {
      return $this->DefaultContract;
    }

    /**
     * @param string $DefaultContract
     * @return \argilla\modules\merlion\api\wsdlClasses\ContractsResult
     */
    public function setDefaultContract($DefaultContract)
    {
      $this->DefaultContract = $DefaultContract;
      return $this;
    }

}
