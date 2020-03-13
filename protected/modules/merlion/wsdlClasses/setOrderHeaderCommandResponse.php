<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setOrderHeaderCommandResponse
{

    /**
     * @var int $setOrderHeaderCommandResult
     */
    protected $setOrderHeaderCommandResult = null;

    /**
     * @param int $setOrderHeaderCommandResult
     */
    public function __construct($setOrderHeaderCommandResult)
    {
      $this->setOrderHeaderCommandResult = $setOrderHeaderCommandResult;
    }

    /**
     * @return int
     */
    public function getSetOrderHeaderCommandResult()
    {
      return $this->setOrderHeaderCommandResult;
    }

    /**
     * @param int $setOrderHeaderCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommandResponse
     */
    public function setSetOrderHeaderCommandResult($setOrderHeaderCommandResult)
    {
      $this->setOrderHeaderCommandResult = $setOrderHeaderCommandResult;
      return $this;
    }

}
