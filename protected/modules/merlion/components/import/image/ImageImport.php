<?php

namespace argilla\modules\merlion\components\import\image;

use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\CategoryList;
use argilla\modules\merlion\components\import\AbstractImport;

class ImageImport extends AbstractImport
{
  public function run()
  {
    $importMediator = new ImportMediator();

    $merlionDataSource = new ImageSource($importMediator);
    $merlionDataSource->setCategoryListForImport($this->categoryIdList);
    $importMediator->setDataSource($merlionDataSource);

    $merlionDataConverter = new ImageDataConverter($importMediator);
    $importMediator->setDataConverter($merlionDataConverter);

    $argillaDataWriter = new DataWriter($importMediator);
    $importMediator->setDataDestination($argillaDataWriter);

    $merlionDataSource->getData([]);
  }
}