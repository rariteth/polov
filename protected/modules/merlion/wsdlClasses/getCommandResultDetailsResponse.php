<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCommandResultDetailsResponse
{

    /**
     * @var ArrayOfCommandResult $getCommandResultDetailsResult
     */
    protected $getCommandResultDetailsResult = null;

    /**
     * @param ArrayOfCommandResult $getCommandResultDetailsResult
     */
    public function __construct($getCommandResultDetailsResult)
    {
      $this->getCommandResultDetailsResult = $getCommandResultDetailsResult;
    }

    /**
     * @return ArrayOfCommandResult
     */
    public function getGetCommandResultDetailsResult()
    {
      return $this->getCommandResultDetailsResult;
    }

    /**
     * @param ArrayOfCommandResult $getCommandResultDetailsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCommandResultDetailsResponse
     */
    public function setGetCommandResultDetailsResult($getCommandResultDetailsResult)
    {
      $this->getCommandResultDetailsResult = $getCommandResultDetailsResult;
      return $this;
    }

}
