<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getRepresentativeResponse
{

    /**
     * @var ArrayOfRepresentativeResult $getRepresentativeResult
     */
    protected $getRepresentativeResult = null;

    /**
     * @param ArrayOfRepresentativeResult $getRepresentativeResult
     */
    public function __construct($getRepresentativeResult)
    {
      $this->getRepresentativeResult = $getRepresentativeResult;
    }

    /**
     * @return ArrayOfRepresentativeResult
     */
    public function getGetRepresentativeResult()
    {
      return $this->getRepresentativeResult;
    }

    /**
     * @param ArrayOfRepresentativeResult $getRepresentativeResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getRepresentativeResponse
     */
    public function setGetRepresentativeResult($getRepresentativeResult)
    {
      $this->getRepresentativeResult = $getRepresentativeResult;
      return $this;
    }

}
