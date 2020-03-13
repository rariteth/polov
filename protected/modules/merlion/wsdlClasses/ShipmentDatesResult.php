<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ShipmentDatesResult
{

    /**
     * @var string $Date
     */
    protected $Date = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getDate()
    {
      return $this->Date;
    }

    /**
     * @param string $Date
     * @return \argilla\modules\merlion\api\wsdlClasses\ShipmentDatesResult
     */
    public function setDate($Date)
    {
      $this->Date = $Date;
      return $this;
    }

}
