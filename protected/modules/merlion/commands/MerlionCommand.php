<?php
namespace argilla\modules\merlion\commands;

use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\CategoryList;
use argilla\modules\merlion\components\imageLoader\ImageLoader;
use argilla\modules\merlion\components\import\image\ImageImport;
use argilla\modules\merlion\components\import\product\ProductImport;
use argilla\modules\merlion\DataConverter;
use argilla\modules\merlion\MerlionDataSource;

class MerlionCommand extends \CConsoleCommand
{
  public function actionImportProducts()
  {
    $productImport = new ProductImport();
    $productImport->setCategoryIdList(CategoryList::getList());
    $productImport->run();
  }

  public function actionLoadImages()
  {
    $imageLoader = new ImageLoader();
    $imageLoader->loadImagesByCategoryList(CategoryList::getList());
  }

  public function actionImportImages()
  {
    $import = new ImageImport();
    $import->setCategoryIdList(CategoryList::getList());
    $import->run();
  }

/*  public function actionImportParameters()
  {
    $importMediator = new ImportMediator();

    $merlionDataSource = new MerlionDataSource($importMediator);
    $merlionDataSource->setCategoryListForImport(CategoryList::getList());

    $argillaDataConverter = new DataConverter($importMediator);

    $argillaDataWriter = new DataWriter($importMediator);

    $importMediator->setDataSource($merlionDataSource);
    $importMediator->setDataConverter($argillaDataConverter);
    $importMediator->setDataDestination($argillaDataWriter);

    $merlionDataSource->run();
  }
  */

}