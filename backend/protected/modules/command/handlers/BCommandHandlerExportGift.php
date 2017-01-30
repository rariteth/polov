<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerExportGift
{
  /** @var  string */
  private $path;

  /** @var array */
  private $filters;

  public function handle($params)
  {
    $this->filters = isset($params['criteria']) ? $params['criteria'] : [];

    if(empty($params['filepath']))
      throw new CException("{$params['filepath']} Файл не найден");
    $this->path = $params['filepath'];

    $fp = fopen($this->path, 'w+');
    fputcsv($fp, $this->getHeader());
    fputcsv($fp, [null, null]);

    foreach($this->getRows() as $row)
      fputcsv($fp, $row);

    fclose($fp);
    return true;
  }

  private function getHeader()
  {
    return ['товар', 'подарки'];
  }

  private function getRows()
  {
    $sqlCommand = Yii::app()->db->createCommand();
    $sqlCommand->from('{{association}} as association');
    $sqlCommand->select('association.src_id, association.dst_id');
    $sqlCommand->where('src = "BProduct" AND dst = "BGift"');
    $rows = $sqlCommand->queryAll();

    $rows = Arr::index($rows, 'dst_id', 'src_id');
    $result = [];
    foreach($rows as $product => $gifts)
      yield $product => [$product, join(', ', array_keys($gifts))];

    return $result;
  }
}