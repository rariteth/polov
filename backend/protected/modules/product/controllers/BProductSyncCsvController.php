<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.controllers
 */
class BProductSyncCsvController extends BController
{
  public $position = 150;

  public $name = 'Обновление';

  public $modelClass = 'BProductSyncCsv';

  public function actionImport($id)
  {
    /**
     * @var BProductSyncCsv $model
     */
    $model = BProductSyncCsv::model()->findByPk($id);
    if( !$model )
      throw new CHttpException(500, 'Неверный id');

    if(!$model->isReady())
      return true;

    $model->status = BProductSyncCsv::STATUS_PROCESS;

    try{
      $this->import($model);
      $model->status = BProductSyncCsv::STATUS_SUCCESS;
      $model->save();
    }
    catch (Exception $e)
    {
      $model->status = BProductSyncCsv::STATUS_ERROR;
      $model->save();
    }
  }

  public function actionExport()
  {
    $map = [
      ['index' => 0, 'property' => 'id', 'header' => 'ID'],
      ['index' => 1, 'property' => 'sync_id', 'header' => 'SyncID'],
      ['index' => 2, 'property' => 'name', 'header' => 'Название'],
      ['index' => 3, 'property' => 'partition.name', 'header' => 'Основной раздел'],
      ['index' => 4, 'property' => 'section.name', 'header' => 'Раздел'],
      ['index' => 5, 'property' => 'type.name', 'header' => 'Тип'],
      ['index' => 6, 'property' => 'category.name', 'header' => 'Бренд'],
      ['index' => 7, 'property' => 'year.name', 'header' => 'Год'],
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

    $searchProvider = (new BFilter())->createFilterModel('BProduct')->search();

    $dataProvider = new BProductCsvCollection($searchProvider, $map);

    $path = Yii::getPathOfAlias('frontend') . '/../f/upload/csv/export.csv';
    $csv = new BProductCsvWriter($path);
    $csv->open();
    set_time_limit(0);
    $csv->write($dataProvider->getHeader());
    foreach($dataProvider->getRows() as $product)
      $csv->write($product);
    $csv->close();
    $csv->render();
  }

  protected function import($model)
  {
    $map = [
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

    $file = Yii::getPathOfAlias('frontend') . '/../f/product/' . $model->file;

    $reader = new BProductSyncImportCsvReaderRow(0, $map);

    $csv = new SplFileObject($file);
    $csv->setFlags(SplFileObject::READ_CSV);
    while(!$csv->eof())
    {
      $row = $csv->fgetcsv();
      $line = $csv->key();
      if($line === 0)
        continue;

      $product = $reader->parse($row);
      if($product !== false)
        Yii::app()->db->createCommand()->update('{{product}}', $product->getAttributes(), "id = :id", [':id' => $product->getId()]);
    }
  }
}