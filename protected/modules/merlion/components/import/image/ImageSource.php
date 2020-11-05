<?php
namespace argilla\modules\merlion\components\import\image;

use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\IteratorBuffer;
use argilla\modules\merlion\components\MerlionDataLoader;

class ImageSource extends AbstractImportComponent
{
  /** @var MerlionDataLoader */
  private $dataLoader;

  private $categoryList;

  public function init(): void
  {
    $this->dataLoader = new MerlionDataLoader();
  }

  public function setCategoryListForImport(array $categoryList)
  {
    $this->categoryList = $categoryList;
  }

  public function getData(array $data)
  {
    $this->dataLoader->getImagesByCategoryListPerPage($this->categoryList, function ($data) {
      $this->mediator->sendData($this, $data);
    });
    // Данные из потока выбараются порциями и передаются дальше на обработку
/*    $buffer = new IteratorBuffer($this->dataLoader->getImagesByCategoryList($this->categoryList), 100);
    $buffer->setCallback(function ($data) {
      $this->mediator->sendData($this, $data);
    });

    $buffer->run();*/
  }
}