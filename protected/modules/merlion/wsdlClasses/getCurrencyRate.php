<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCurrencyRate
{

    /**
     * @var string $date
     */
    protected $date = null;

    /**
     * @param string $date
     */
    public function __construct($date)
    {
      $this->date = $date;
    }

    /**
     * @return string
     */
    public function getDate()
    {
      return $this->date;
    }

    /**
     * @param string $date
     * @return \argilla\modules\merlion\api\wsdlClasses\getCurrencyRate
     */
    public function setDate($date)
    {
      $this->date = $date;
      return $this;
    }

}
