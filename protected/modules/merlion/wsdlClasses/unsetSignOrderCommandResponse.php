<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class unsetSignOrderCommandResponse
{

    /**
     * @var int $unsetSignOrderCommandResult
     */
    protected $unsetSignOrderCommandResult = null;

    /**
     * @param int $unsetSignOrderCommandResult
     */
    public function __construct($unsetSignOrderCommandResult)
    {
      $this->unsetSignOrderCommandResult = $unsetSignOrderCommandResult;
    }

    /**
     * @return int
     */
    public function getUnsetSignOrderCommandResult()
    {
      return $this->unsetSignOrderCommandResult;
    }

    /**
     * @param int $unsetSignOrderCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\unsetSignOrderCommandResponse
     */
    public function setUnsetSignOrderCommandResult($unsetSignOrderCommandResult)
    {
      $this->unsetSignOrderCommandResult = $unsetSignOrderCommandResult;
      return $this;
    }

}
