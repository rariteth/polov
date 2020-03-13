<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCommandResultResponse
{

    /**
     * @var ArrayOfCommandResult $getCommandResultResult
     */
    protected $getCommandResultResult = null;

    /**
     * @param ArrayOfCommandResult $getCommandResultResult
     */
    public function __construct($getCommandResultResult)
    {
      $this->getCommandResultResult = $getCommandResultResult;
    }

    /**
     * @return ArrayOfCommandResult
     */
    public function getGetCommandResultResult()
    {
      return $this->getCommandResultResult;
    }

    /**
     * @param ArrayOfCommandResult $getCommandResultResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCommandResultResponse
     */
    public function setGetCommandResultResult($getCommandResultResult)
    {
      $this->getCommandResultResult = $getCommandResultResult;
      return $this;
    }

}
