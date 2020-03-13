<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsBarcodesResponse
{

    /**
     * @var ArrayOfItemsBarcodesResult $getItemsBarcodesResult
     */
    protected $getItemsBarcodesResult = null;

    /**
     * @param ArrayOfItemsBarcodesResult $getItemsBarcodesResult
     */
    public function __construct($getItemsBarcodesResult)
    {
      $this->getItemsBarcodesResult = $getItemsBarcodesResult;
    }

    /**
     * @return ArrayOfItemsBarcodesResult
     */
    public function getGetItemsBarcodesResult()
    {
      return $this->getItemsBarcodesResult;
    }

    /**
     * @param ArrayOfItemsBarcodesResult $getItemsBarcodesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsBarcodesResponse
     */
    public function setGetItemsBarcodesResult($getItemsBarcodesResult)
    {
      $this->getItemsBarcodesResult = $getItemsBarcodesResult;
      return $this;
    }

}
