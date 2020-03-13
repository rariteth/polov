<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsImagesResponse
{

    /**
     * @var ArrayOfItemsImagesResult $getItemsImagesResult
     */
    protected $getItemsImagesResult = null;

    /**
     * @param ArrayOfItemsImagesResult $getItemsImagesResult
     */
    public function __construct($getItemsImagesResult)
    {
      $this->getItemsImagesResult = $getItemsImagesResult;
    }

    /**
     * @return ArrayOfItemsImagesResult
     */
    public function getGetItemsImagesResult()
    {
      return $this->getItemsImagesResult;
    }

    /**
     * @param ArrayOfItemsImagesResult $getItemsImagesResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsImagesResponse
     */
    public function setGetItemsImagesResult($getItemsImagesResult)
    {
      $this->getItemsImagesResult = $getItemsImagesResult;
      return $this;
    }

}
