<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerImportGift
{
  /** @var  string */
  private $path;

  public function handle($params)
  {
    if(empty($params['filepath']) || !file_exists($params['filepath']))
      throw new CException("{$params['filepath']} отсутствует на диске");

    $this->path = $params['filepath'];

    foreach($this->getProducts() as $product => $insert)
    {
      Yii::app()->db->createCommand()->delete('{{association}}', "src = 'BProduct' AND dst = 'BGift' AND src_id = :id", [':id' => $product]);
      Yii::app()->db->commandBuilder->createMultipleInsertCommand('{{association}}', $insert)->execute();
    }
  }

  private function getProducts()
  {
    $reader = new SplFileObject($this->path);
    $reader->setFlags(SplFileObject::READ_CSV);
    $reader->seek(1);
    while( !$reader->eof() )
    {
      $line = $reader->key();
      $row = $reader->fgetcsv();
      $model = new BCommandModelGift($row);
      if(!$model->isValid())
        continue;

      $product = $model->getProduct();
      $insert = [];
      foreach($model->getGifts() as $gift)
      {
        $insert[] = [
          'src' => 'BProduct',
          'src_frontend' => 'Product',
          'src_id' => $product,
          'dst' => 'BGift',
          'dst_frontend' => 'Gift',
          'dst_id' => $gift,
          'position' => 0,
        ];
      }
      yield $product => $insert;
    }
  }
}

class BCommandModelGift
{
  private $product;

  private $gifts;

  public function __construct($row)
  {
    if(empty($row[0]) || empty($row[1]))
      return false;

    $this->product = (int) $row[0];
    $gifts = explode(',', $row[1]);
    $gifts = is_array($gifts) ? array_map('trim', $gifts) : null;
    foreach($gifts as $gift)
    {
      if(empty($gift))
        continue;
      $this->gifts[] = $gift;
    }
  }

  public function isValid()
  {
    return !empty($this->product) && !empty($this->gifts);
  }

  public function getProduct()
  {
    return $this->product;
  }

  public function getGifts()
  {
    return $this->gifts;
  }
}