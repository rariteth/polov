<?php

namespace argilla\modules\merlion\components\imageLoader;

use argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult;
use argilla\modules\merlion\components\MerlionDataLoader;
use GlobalConfig;
use Iterator;

class ImageLoader
{
  private $imageUrlTemplate = 'http://img.merlion.ru/items/';

  private $dataLoader;

  private $fileDownloader;

  public function __construct()
  {
    $this->dataLoader = new MerlionDataLoader();
    $this->fileDownloader = new FileDownloader();
  }

  public function loadImagesByCategoryList(array $categoryList)
  {
    $this->fileDownloader->setDestinationPath(GlobalConfig::instance()->rootPath.'/f/merlion');

    foreach($this->dataLoader->getImagesByCategoryList($categoryList)as $item)
    {
      $imageUrl = $this->imageUrlTemplate.$item->getFileName();
      $this->fileDownloader->downloadFile($imageUrl);
    }
  }
}