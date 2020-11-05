<?php
namespace argilla\modules\merlion\components\import\dumpAndPrice;

use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\components\import\AbstractImport;


class PriceImport extends AbstractImport
{
  public function run()
  {
    $importMediator = new ImportMediator();

    $priceDataSource = new PriceSource($importMediator);
    $priceDataSource->setProductIdList($this->productIdList);
    $importMediator->setDataSource($priceDataSource);

    $parameterDataConverter = new PriceDataConverter($importMediator);
    $importMediator->setDataConverter($parameterDataConverter);

    $argillaDataWriter = new DataWriter($importMediator);
    $importMediator->setDataDestination($argillaDataWriter);

    $priceDataSource->getData([]);
  }

}