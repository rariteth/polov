<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsPropertiesSectionsResponse
{

    /**
     * @var ArrayOfItemsPropertiesSectionsResult $getItemsPropertiesSectionsResult
     */
    protected $getItemsPropertiesSectionsResult = null;

    /**
     * @param ArrayOfItemsPropertiesSectionsResult $getItemsPropertiesSectionsResult
     */
    public function __construct($getItemsPropertiesSectionsResult)
    {
      $this->getItemsPropertiesSectionsResult = $getItemsPropertiesSectionsResult;
    }

    /**
     * @return ArrayOfItemsPropertiesSectionsResult
     */
    public function getGetItemsPropertiesSectionsResult()
    {
      return $this->getItemsPropertiesSectionsResult;
    }

    /**
     * @param ArrayOfItemsPropertiesSectionsResult $getItemsPropertiesSectionsResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsPropertiesSectionsResponse
     */
    public function setGetItemsPropertiesSectionsResult($getItemsPropertiesSectionsResult)
    {
      $this->getItemsPropertiesSectionsResult = $getItemsPropertiesSectionsResult;
      return $this;
    }

}
