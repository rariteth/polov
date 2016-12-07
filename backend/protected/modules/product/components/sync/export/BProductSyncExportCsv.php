<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductSyncExportCsv
{
  private $filename;

  private $dir;

  private $web;

  public function __construct($dir, $filename, $url)
  {
    $this->dir = rtrim($dir, '/') . '/';
    if(!is_dir($this->dir) && !is_writeable($this->dir))
      throw new Exception('Директория ' . $this->dir . ' отсутствует или недоступна для записи');

    $this->web = $url;
    $this->filename = ltrim($filename, '/');
  }

  public function getFileName()
  {
    return $this->filename;
  }

  public function getTemporaryPath()
  {
    return $this->dir . '_' . $this->filename;
  }

  public function getPath()
  {
    return $this->dir . $this->filename;
  }

  public function getUrl()
  {
    return $this->web . $this->filename;
  }

  public function isProcess()
  {
    return file_exists($this->getTemporaryPath());
  }

  public function isComplete()
  {
    return file_exists($this->getPath());
  }

  public function export(BProductCsvCollection $dataProvider)
  {
    $fp = fopen($this->getTemporaryPath(), 'w+');
    fputcsv($fp, $dataProvider->getHeader());
    foreach($dataProvider->getRows() as $row)
      fputcsv($fp, $row);
    fclose($fp);

    rename($this->getTemporaryPath(), $this->getPath());
    chmod($this->getPath(), 0777);
  }
}