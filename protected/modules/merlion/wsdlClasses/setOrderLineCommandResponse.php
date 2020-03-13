<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setOrderLineCommandResponse
{

    /**
     * @var int $setOrderLineCommandResult
     */
    protected $setOrderLineCommandResult = null;

    /**
     * @param int $setOrderLineCommandResult
     */
    public function __construct($setOrderLineCommandResult)
    {
      $this->setOrderLineCommandResult = $setOrderLineCommandResult;
    }

    /**
     * @return int
     */
    public function getSetOrderLineCommandResult()
    {
      return $this->setOrderLineCommandResult;
    }

    /**
     * @param int $setOrderLineCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderLineCommandResponse
     */
    public function setSetOrderLineCommandResult($setOrderLineCommandResult)
    {
      $this->setOrderLineCommandResult = $setOrderLineCommandResult;
      return $this;
    }

}
