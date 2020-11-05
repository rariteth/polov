<?php

namespace argilla\modules\merlion\components\import\parameter;

use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\IteratorBuffer;
use argilla\modules\merlion\components\MerlionDataLoader;

class ParameterSource extends AbstractImportComponent
{
  /** @var MerlionDataLoader */
  private $dataLoader;

  private $categoryList = [];

  private $productIdList = [];

  public function init(): void
  {
    $this->dataLoader = new MerlionDataLoader();
  }

  public function setCategoryListForImport(array $categoryList)
  {
    $this->categoryList = $categoryList;
  }

  /**
   * @param array $productIdList
   *
   * @return ParameterSource
   */
  public function setProductIdList(array $productIdList): ParameterSource
  {
    $this->productIdList = $productIdList;

    return $this;
  }

   public function getData(array $data)
   {
     if( !empty($this->productIdList) )
     {
       $this->dataLoader->getParametersPerPage($this->productIdList, 50, function ($parameter) {
         $this->mediator->sendData($this, $parameter);
       });
     }
    }

/*  public function getData(array $data)
  {
    $buffer = new IteratorBuffer($this->getParameters(), 5000000);
    $buffer->setCallback(function ($parameter) {
      $this->mediator->sendData($this, $parameter);
    });

    $buffer->run();
  }*/

/*  protected function getParameters()
  {
    if( !empty($this->productIdList) )
      return $this->dataLoader->getParameters($this->productIdList, 50, null);

    return $this->dataLoader->getParametersByCategoryList($this->categoryList);
  }*/
}
