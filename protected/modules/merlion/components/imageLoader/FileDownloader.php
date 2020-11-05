<?php

namespace argilla\modules\merlion\components\imageLoader;

use Throwable;

class FileDownloader
{
  const SKIP_EXISTS = 'skip';

  private $destinationPath;

  private $mode = self::SKIP_EXISTS;

  public function setDestinationPath($path)
  {
    $this->destinationPath = rtrim($path, "/")."/";
  }

  public function setMode(string $mode)
  {
    $this->mode = $mode;
  }

  public function downloadFileList(array $fileUrlList)
  {
    foreach($fileUrlList as $fileUrl)
    {
      $this->downloadFile($fileUrl);
    }
  }

  public function downloadFile($fileUrl)
  {
    try
    {
      $fileName = basename($fileUrl);
      $filePath = $this->destinationPath.$fileName;

      if( $this->mode == self::SKIP_EXISTS && file_exists($filePath) )
        return;

      file_put_contents($filePath, fopen($fileUrl, 'r'));
    }
    catch(Throwable $throwable)
    {

    }
  }
}