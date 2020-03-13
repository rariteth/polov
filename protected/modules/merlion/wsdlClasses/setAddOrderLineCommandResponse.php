<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setAddOrderLineCommandResponse
{

    /**
     * @var int $setAddOrderLineCommandResult
     */
    protected $setAddOrderLineCommandResult = null;

    /**
     * @param int $setAddOrderLineCommandResult
     */
    public function __construct($setAddOrderLineCommandResult)
    {
      $this->setAddOrderLineCommandResult = $setAddOrderLineCommandResult;
    }

    /**
     * @return int
     */
    public function getSetAddOrderLineCommandResult()
    {
      return $this->setAddOrderLineCommandResult;
    }

    /**
     * @param int $setAddOrderLineCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setAddOrderLineCommandResponse
     */
    public function setSetAddOrderLineCommandResult($setAddOrderLineCommandResult)
    {
      $this->setAddOrderLineCommandResult = $setAddOrderLineCommandResult;
      return $this;
    }

}
