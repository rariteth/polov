<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductCsvWriter
{
  protected $path;

  protected $fp;

  /**
   * @param string $path
   *
   * @throws Exception
   */
  public function __construct($path)
  {
    $pathinfo = pathinfo($path);
    if(!is_dir($pathinfo['dirname']))
      throw new Exception('Директория ' . $pathinfo['dirname'] . ' отсутствует');

    $this->path = $path;
  }

  public function open()
  {
    $this->fp = fopen($this->path, 'w+');
  }

  public function write(array $row)
  {
    return fputcsv($this->fp, $row);
  }

  public function close()
  {
    return fclose($this->fp);
  }

  public function render()
  {
    $file = realpath($this->path);

    if (ob_get_level())
      ob_end_clean();

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename=' . basename($file));
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));

    readfile($file);
  }
}