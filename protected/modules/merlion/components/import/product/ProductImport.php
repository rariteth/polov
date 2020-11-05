<?php

namespace argilla\modules\merlion\components\import\product;

use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\components\import\AbstractImport;

class ProductImport extends AbstractImport
{
  protected $structureCollator;

  public function run()
  {
    $importMediator = new ImportMediator();

    $productDataSource = new ProductSource($importMediator);
    $productDataSource->setCategoryListForImport($this->categoryIdList);
    $importMediator->setDataSource($productDataSource);

    $productDataConverter = new ProductDataConverter($importMediator);
    $productDataConverter->setStructureCollator($this->structureCollator);
    $importMediator->setDataConverter($productDataConverter);

    $argillaDataWriter = new DataWriter($importMediator);
    $importMediator->setDataDestination($argillaDataWriter);

    $productDataSource->getData([]);
  }

  /**
   * @param mixed $structureCollator
   *
   * @return ProductImport
   */
  public function setStructureCollator($structureCollator)
  {
    $this->structureCollator = $structureCollator;

    return $this;
  }
}