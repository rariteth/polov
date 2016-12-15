<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerImportProduct
{
  /** @var  string */
  private $path;

  private $map = [
    ['index' => 8, 'property' => 'visible', 'header' => 'Видимость'],
    ['index' => 9, 'property' => 'special_price', 'header' => 'Спец. цена'],
    ['index' => 10, 'property' => 'sale', 'header' => 'Распродажа'],
    ['index' => 11, 'property' => 'hit', 'header' => 'Хит'],
    ['index' => 12, 'property' => 'action', 'header' => 'Акция'],
    ['index' => 13, 'property' => 'novelty', 'header' => 'Новинка'],
    ['index' => 14, 'property' => 'status_call', 'header' => 'Статус звоните'],
    ['index' => 15, 'property' => 'better_price', 'header' => 'Лучшая цена'],
    ['index' => 16, 'property' => 'rent', 'header' => 'Аренда'],
    ['index' => 17, 'property' => 'found_cheaper', 'header' => 'Найти дешевле'],
  ];

  public function handle($params)
  {
    if(empty($params['filepath']) || !file_exists($params['filepath']))
      throw new CException("{$params['filepath']} отсутствует на диске");

    $this->path = $params['filepath'];

    foreach($this->getProducts() as $id => $attributes)
    {
      Yii::app()->db->createCommand()->update('{{product}}', $attributes, "id = :id", [':id' => $id]);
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

      $row = array_map('trim', $row);
      $product = $this->parseRow($row);

      if($product !== false)
        yield $row[0] => $product;
    }
  }

  private function parseRow($row)
  {
    $id = empty($row[0]) ? false : $row[0];

    $attributes = [];
    foreach( $this->map as $column )
      $attributes[$column['property']] = !isset($row[$column['index']]) ? null : $row[$column['index']];

    $attributes = array_filter($attributes, function ($attribute) {
      return ($attribute === null || empty($attribute)) && $attribute !== '0' ? false : true;
    });

    return ($id == false || empty($attributes)) ? false : $attributes;
  }
}