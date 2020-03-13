<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCommandResultDetails
{

    /**
     * @var string $operation_no
     */
    protected $operation_no = null;

    /**
     * @param string $operation_no
     */
    public function __construct($operation_no)
    {
      $this->operation_no = $operation_no;
    }

    /**
     * @return string
     */
    public function getOperation_no()
    {
      return $this->operation_no;
    }

    /**
     * @param string $operation_no
     * @return \argilla\modules\merlion\api\wsdlClasses\getCommandResultDetails
     */
    public function setOperation_no($operation_no)
    {
      $this->operation_no = $operation_no;
      return $this;
    }

}
