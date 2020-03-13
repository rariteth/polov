<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setSignOrderCommandResponse
{

    /**
     * @var int $setSignOrderCommandResult
     */
    protected $setSignOrderCommandResult = null;

    /**
     * @param int $setSignOrderCommandResult
     */
    public function __construct($setSignOrderCommandResult)
    {
      $this->setSignOrderCommandResult = $setSignOrderCommandResult;
    }

    /**
     * @return int
     */
    public function getSetSignOrderCommandResult()
    {
      return $this->setSignOrderCommandResult;
    }

    /**
     * @param int $setSignOrderCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setSignOrderCommandResponse
     */
    public function setSetSignOrderCommandResult($setSignOrderCommandResult)
    {
      $this->setSignOrderCommandResult = $setSignOrderCommandResult;
      return $this;
    }

}
