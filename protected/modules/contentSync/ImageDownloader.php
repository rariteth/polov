<?php

namespace argilla\modules\contentSync;

use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\modules\merlion\components\imageLoader\FileDownloader;

class ImageDownloader
{
  private $downloadFromUrl;

  private $fileDownloader;


  public function __construct($downloadFromUrl, $saveToPath)
  {
    $this->fileDownloader = new FileDownloader();
    if( !file_exists($saveToPath) )
      \CFileHelper::createDirectory($saveToPath, 0777);

    $this->fileDownloader->setDestinationPath($saveToPath);
    $this->downloadFromUrl = $downloadFromUrl;
  }

  public function downloadImagesByIterator($iterator)
  {
    foreach($iterator as $fileName)
    {
      if(empty($fileName))
        continue;

      $imageUrl = $this->downloadFromUrl.$fileName;
      $this->fileDownloader->downloadFile($imageUrl);
    }
  }
}