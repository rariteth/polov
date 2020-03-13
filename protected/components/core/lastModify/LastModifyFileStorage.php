<?php

namespace argilla\core\lastModify;

use DateTime;

class LastModifyFileStorage implements LastModifyStorageInterface
{
  private $filePath;

  private $dateTimeFormat = 'Y-m-d H:i:s';

  public function __construct($name)
  {
    $this->filePath = $this->getPath($name);
  }

  public function getDateTime(): DateTime
  {
    $data = file_get_contents($this->filePath);

    $data = !empty($data) ? $data : '2000-01-01 00:00:00';

    return DateTime::createFromFormat($this->dateTimeFormat, $data);
  }

  public function update()
  {
    file_put_contents($this->filePath, (new DateTime())->format($this->dateTimeFormat));
  }

  private function getPath($fileName)
  {
    $dir = \GlobalConfig::instance()->rootPath.'/protected/runtime/last_modify';
    $filePath = $dir.'/'.$fileName.'.dat';

    if( file_exists($filePath) )
      return $filePath;

    if( !file_exists($dir) )
      \CFileHelper::createDirectory($dir);

    file_put_contents($filePath, '');
    @chmod($filePath, 0777);

    return $filePath;
  }

}