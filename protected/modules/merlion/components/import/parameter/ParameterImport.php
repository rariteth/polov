<?php

namespace argilla\modules\merlion\components\import\parameter;

use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\components\import\AbstractImport;
use argilla\modules\merlion\components\MerlionApiFactory;

class ParameterImport extends AbstractImport
{
  public function run()
  {
    $importMediator = new ImportMediator();

    $parameterDataSource = new ParameterSource($importMediator);
    if( !empty($this->productIdList) )
      $parameterDataSource->setProductIdList($this->productIdList);
    else
      $parameterDataSource->setCategoryListForImport($this->categoryIdList);

    $importMediator->setDataSource($parameterDataSource);

    $api = MerlionApiFactory::create();
    $propertySections = $api->getPropertiesSections();

    $parameterDataConverter = new ParameterDataConverter($importMediator);
    $parameterDataConverter->setMerlionPropertyGroupList($propertySections);
    $importMediator->setDataConverter($parameterDataConverter);

    $argillaDataWriter = new DataWriter($importMediator);
    $importMediator->setDataDestination($argillaDataWriter);

    $parameterDataSource->getData([]);
  }
}