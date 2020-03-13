<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setDeleteOrderCommandResponse
{

    /**
     * @var int $setDeleteOrderCommandResult
     */
    protected $setDeleteOrderCommandResult = null;

    /**
     * @param int $setDeleteOrderCommandResult
     */
    public function __construct($setDeleteOrderCommandResult)
    {
      $this->setDeleteOrderCommandResult = $setDeleteOrderCommandResult;
    }

    /**
     * @return int
     */
    public function getSetDeleteOrderCommandResult()
    {
      return $this->setDeleteOrderCommandResult;
    }

    /**
     * @param int $setDeleteOrderCommandResult
     * @return \argilla\modules\merlion\api\wsdlClasses\setDeleteOrderCommandResponse
     */
    public function setSetDeleteOrderCommandResult($setDeleteOrderCommandResult)
    {
      $this->setDeleteOrderCommandResult = $setDeleteOrderCommandResult;
      return $this;
    }

}
