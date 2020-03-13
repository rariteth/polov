<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getShipmentMethods
{

    /**
     * @var string $code
     */
    protected $code = null;

    /**
     * @param string $code
     */
    public function __construct($code)
    {
      $this->code = $code;
    }

    /**
     * @return string
     */
    public function getCode()
    {
      return $this->code;
    }

    /**
     * @param string $code
     * @return \argilla\modules\merlion\api\wsdlClasses\getShipmentMethods
     */
    public function setCode($code)
    {
      $this->code = $code;
      return $this;
    }

}
