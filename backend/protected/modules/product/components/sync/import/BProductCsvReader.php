<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductCsvRepository
{
  /** @var  SplFileObject */
  private $fp;

  public function __construct($file)
  {
    if(!is_file($file))
      throw new Exception('Файл ' . $file . ' не найден');

    $this->fp = new SplFileObject($file);
  }

  public function getRows()
  {
    while(!$this->fp->eof())
      yield $this->getRow();
  }

  public function getRow()
  {
    $row = $this->fp->fgetcsv();
    return array_map('trim', $row);
  }
}