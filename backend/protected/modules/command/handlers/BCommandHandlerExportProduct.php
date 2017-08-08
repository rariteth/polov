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

    'assignment.section.name' => 'Раздел',
    'assignment.type.name' => 'Тип',
    'assignment.category.name' => 'Производитель',
    'assignment.country.name' => 'Страна',
    'assignment.year.name' => 'Год',

    'available.visible' => 'Видимость',
    'available.dump' => 'Наличие',
    'available.position' => 'Позиция',

    'content.url' => 'url',
    'content.name' => 'Заголовок',
    'content.nameAlternative' => 'Альтернативный заголовок',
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