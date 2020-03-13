<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getRepresentative
{

    /**
     * @var string $CounterAgentCode
     */
    protected $CounterAgentCode = null;

    /**
     * @param string $CounterAgentCode
     */
    public function __construct($CounterAgentCode)
    {
      $this->CounterAgentCode = $CounterAgentCode;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getRepresentative
     */
    public function setCounterAgentCode($CounterAgentCode)
    {
      $this->CounterAgentCode = $CounterAgentCode;
      return $this;
    }

}
