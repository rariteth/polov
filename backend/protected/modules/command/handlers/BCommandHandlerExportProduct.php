<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

class BCommandHandlerExportProduct implements BCommandHandlerInterface
{
  private $map = [
    'id' => 'ID сайт',
    'syncId' => 'Код',
    'articul' => 'Артикул',
    'price' => 'Цена',

    'section.name' => 'Раздел',
    'type.name' => 'Тип',
    'category.name' => 'Производитель',
    'country.name' => 'Страна',
    'year.name' => 'Год',

    'visible' => 'Видимость',
    'dump' => 'Наличие',
    'position' => 'Позиция',

    'url' => 'url',
    'name' => 'Заголовок',
    'nameAlternative' => 'Альтернативный заголовок',
  ];

  public function handle(BCommand $command, $params = [])
  {
    $command->file->setFilename('export_' . date('YmdHis') . '.csv');

    $fp = fopen($command->file->getPath(), 'w+');
    fputcsv($fp, $this->map);
    fputcsv($fp, array_fill(0, count($this->map), null));

    $repository = new \argilla\catalog\repository\ProductRepository(Yii::app()->db);
    foreach ($repository->findProducts() as $product) {
      $data = [];
      foreach ($this->map as $attribute => $v) {
        $data[$attribute] = CHtml::value($product, $attribute);
      }
      fputcsv($fp, $data);
    }

    fclose($fp);
    $command->save();
    return true;
  }
}