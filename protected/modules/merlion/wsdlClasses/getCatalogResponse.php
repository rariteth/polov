<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCatalogResponse
{

    /**
     * @var ArrayOfCatalogResult $getCatalogResult
     */
    protected $getCatalogResult = null;

    /**
     * @param ArrayOfCatalogResult $getCatalogResult
     */
    public function __construct($getCatalogResult)
    {
      $this->getCatalogResult = $getCatalogResult;
    }

    /**
     * @return ArrayOfCatalogResult
     */
    public function getGetCatalogResult()
    {
      return $this->getCatalogResult;
    }

    /**
     * @param ArrayOfCatalogResult $getCatalogResult
     * @return \argilla\modules\merlion\api\wsdlClasses\getCatalogResponse
     */
    public function setGetCatalogResult($getCatalogResult)
    {
      $this->getCatalogResult = $getCatalogResult;
      return $this;
    }

}
