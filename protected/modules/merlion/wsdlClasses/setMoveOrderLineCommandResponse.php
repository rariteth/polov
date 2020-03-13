<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setMoveOrderLineCommandResponse
{

    /**
     * @var int $setMoveOrderLineCommandResult
     */
    protected $setMoveOrderLineCommandResult = null;

    /**
     * @param int $setMoveOrderLineCommandResult
     */
    public function __construct($setMoveOrderLineCommandResult)
    {
      $this->setMoveOrderLineCommandResult = $setMoveOrderLineCommandResult;
    }

    /**
     * @return int
     */
    public function getSetMoveOrderLineCommandResult()
    {
      return $this->setMoveOrderLineCommandResult;
    }

    /**
     * @param int $setMoveOrderLineCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setMoveOrderLineCommandResponse
     */
    public function setSetMoveOrderLineCommandResult($setMoveOrderLineCommandResult)
    {
      $this->setMoveOrderLineCommandResult = $setMoveOrderLineCommandResult;
      return $this;
    }

}
