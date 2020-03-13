<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class RepresentativeResult
{

    /**
     * @var string $Representative
     */
    protected $Representative = null;

    /**
     * @var string $CounterAgentCode
     */
    protected $CounterAgentCode = null;

    /**
     * @var string $StartDate
     */
    protected $StartDate = null;

    /**
     * @var string $EndDate
     */
    protected $EndDate = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getRepresentative()
    {
      return $this->Representative;
    }

    /**
     * @param string $Representative
     * @return \argilla\modules\merlion\api\wsdlClasses\RepresentativeResult
     */
    public function setRepresentative($Representative)
    {
      $this->Representative = $Representative;
      return $this;
    }

    /**
     * @return string
     */
    public function getCounterAgentCode()
    {
      return $this->CounterAgentCode;
    }

    /**
     * @param string $CounterAgentCode
     * @return \argilla\modules\merlion\api\wsdlClasses\RepresentativeResult
     */
    public function setCounterAgentCode($CounterAgentCode)
    {
      $this->CounterAgentCode = $CounterAgentCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getStartDate()
    {
      return $this->StartDate;
    }

    /**
     * @param string $StartDate
     * @return \argilla\modules\merlion\api\wsdlClasses\RepresentativeResult
     */
    public function setStartDate($StartDate)
    {
      $this->StartDate = $StartDate;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndDate()
    {
      return $this->EndDate;
    }

    /**
     * @param string $EndDate
     * @return \argilla\modules\merlion\api\wsdlClasses\RepresentativeResult
     */
    public function setEndDate($EndDate)
    {
      $this->EndDate = $EndDate;
      return $this;
    }

}
