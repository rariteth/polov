<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class helloWorldResponse
{

    /**
     * @var string $helloWorldResult
     */
    protected $helloWorldResult = null;

    /**
     * @param string $helloWorldResult
     */
    public function __construct($helloWorldResult)
    {
      $this->helloWorldResult = $helloWorldResult;
    }

    /**
     * @return string
     */
    public function getHelloWorldResult()
    {
      return $this->helloWorldResult;
    }

    /**
     * @param string $helloWorldResult
     * @return \argilla\modules\merlion\api\wsdlClasses\helloWorldResponse
     */
    public function setHelloWorldResult($helloWorldResult)
    {
      $this->helloWorldResult = $helloWorldResult;
      return $this;
    }

}
