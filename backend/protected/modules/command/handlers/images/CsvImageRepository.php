<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\command\import\images;

class CsvImageRepository
{
  private $directory;

  private $source;

  public function __construct($directory, $source = null)
  {
    $this->changeDirectory($directory);
    if( $source !== null )
      $this->changeSource($source);
  }

  public function changeDirectory($directory)
  {
    if( !is_readable($directory) )
      throw new \DomainException("Проверьте наличие $directory");
    $this->directory = rtrim($directory, '/').'/';
  }

  public function changeSource($source)
  {
    $source = ltrim(trim($source), '/');
    if( !is_readable($this->directory.$source) )
      throw new \DomainException("Не могу прочитать файл: ".$this->directory.$this->source);
    $this->source = $source;
  }

  /**
   * @return ProductImageEntity[]
   */
  public function getProducts()
  {
    return $this->fetchImages();
  }

  private function fetchImages()
  {
    $fp = fopen($this->directory.$this->source, 'r');
    if( $fp == false )
      throw new \DomainException('Ошибка чтения файла');

    $line = 0;
    $images = [];
    while( ($row = fgetcsv($fp)) !== false )
    {
      $line++;
      if( $line < 2 )
        continue;

      array_map('trim', $row);

      $syncId = $row[1];
      $collection = isset($images[$syncId]) ? $images[$syncId] : new ProductImageEntity($syncId);
      if( !empty($row[2]) )
      {
        $collection->addImage($this->directory, $row[2], 'main');
      }

      foreach( [3, 4, 5, 6, 7] as $col )
      {
        if( empty($row[$col]) )
          continue;
        $collection->addImage($this->directory, $row[$col]);
      }
      $images[$collection->getSyncId()] = $collection;
    }
    fclose($fp);

    return $images;
  }
}