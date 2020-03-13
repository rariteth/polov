<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCounterAgentResponse
{

    /**
     * @var ArrayOfDictionaryResult $getCounterAgentResult
     */
    protected $getCounterAgentResult = null;

    /**
     * @param ArrayOfDictionaryResult $getCounterAgentResult
     */
    public function __construct($getCounterAgentResult)
    {
      $this->getCounterAgentResult = $getCounterAgentResult;
    }

    /**
     * @return ArrayOfDictionaryResult
     */
    public function getGetCounterAgentResult()
    {
      return $this->getCounterAgentResult;
    }

    /**
     * @param ArrayOfDictionaryResult $getCounterAgentResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCounterAgentResponse
     */
    public function setGetCounterAgentResult($getCounterAgentResult)
    {
      $this->getCounterAgentResult = $getCounterAgentResult;
      return $this;
    }

}
