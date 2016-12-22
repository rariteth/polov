<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerExportProduct
{
  /** @var  string */
  private $path;

  /** @var array */
  private $filters;

  private $map = [
    ['index' => 0, 'property' => 'id', 'header' => 'ID'],
    ['index' => 1, 'property' => 'sync_id', 'header' => 'SyncID'],
    ['index' => 2, 'property' => 'name', 'header' => 'Название'],
    ['index' => 3, 'property' => 'partition_name', 'header' => 'Основной раздел'],
    ['index' => 4, 'property' => 'section_name', 'header' => 'Раздел'],
    ['index' => 5, 'property' => 'type_name', 'header' => 'Тип'],
    ['index' => 6, 'property' => 'category_name', 'header' => 'Бренд'],
    ['index' => 7, 'property' => 'year_name', 'header' => 'Год'],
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
    $this->filters = isset($params['criteria']) ? $params['criteria'] : [];

    if(empty($params['filepath']))
      throw new CException("{$params['filepath']} Файл не найден");
    $this->path = $params['filepath'];

    $fp = fopen($this->path, 'w+');
    fputcsv($fp, $this->getHeader());
    fputcsv($fp, array_fill(0, count($this->map), null));

    foreach($this->getRows() as $row)
      fputcsv($fp, $row);

    fclose($fp);
    return true;
  }

  private function getHeader()
  {
    $header = [];
    foreach($this->map as $column)
      $header[] = $column['header'];
    return $header;
  }

  private function getRows()
  {
    $sqlCommand = Yii::app()->db->createCommand();
    $sqlCommand->select([
        't.id',
        't.sync_id',
        't.name',

        'partition.name as partition_name',
        'section.name as section_name',
        'type.name as type_name',
        'category.name as category_name',
        'year.name as year_name',

        't.visible',
        't.special_price',
        't.sale',
        't.hit',
        't.action',
        't.novelty',
        't.status_call',
        't.better_price',
        't.rent',
        't.found_cheaper',
      ]);
    $sqlCommand->from('{{product}} as t');
    $sqlCommand->leftJoin('{{product_assignment}} as a', 'a.product_id = t.id');
    $sqlCommand->leftJoin('{{product_partition}} as partition', 'a.partition_id = partition.id');
    $sqlCommand->leftJoin('{{product_section}} as section', 'a.section_id = section.id');
    $sqlCommand->leftJoin('{{product_type}} as type', 'a.type_id = type.id');
    $sqlCommand->leftJoin('{{product_category}} as category', 'a.category_id = category.id');
    $sqlCommand->leftJoin('{{product_year}} as year', 'a.year_id = year.id');
    $sqlCommand->group('t.id');

    //Применение фильтров. Пока только разделам.
    $filter = $this->filters;
    $assignmentColumns = Yii::app()->db->commandBuilder->getSchema()->getTable('{{product_assignment}}')->columns;
    foreach(array_keys($assignmentColumns) as $column)
    {
      if(array_key_exists($column, $filter) && !empty($filter[$column]))
        $sqlCommand->andWhere("a.{$column} = :{$column}", [":{$column}" => $filter[$column]]);
    }
    /*
    $productColumns = Yii::app()->db->commandBuilder->getSchema()->getTable('{{product}}')->columns;
    foreach(array_keys($productColumns) as $column)
    {
      if(array_key_exists($column, $filter) && !empty($filter[$column]))
        $sqlCommand->andWhere("t.{$column} = :{$column}", [":{$column}" => $filter[$column]]);
    }
    */
    $result = $sqlCommand->queryAll();
    return $result;
  }
}