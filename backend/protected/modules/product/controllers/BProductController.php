<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.controllers
 */
class BProductController extends BController
{
  public $position = 10;

  public $name = 'Продукты';

  public $modelClass = 'BProduct';

  public function actionIndex()
  {
    $model = $this->createFilterModel();
    $dataProvider = $model->search();
    $dataProvider->attachEventHandler('onAfterFetchData', [$this, 'setFetchData']);

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
    ));
  }

  /**
   * @throws CHttpException
   */
  public function actionCopyProduct()
  {
    if( Yii::app()->request->isPostRequest )
    {
      $copier = new BProductCopier(Yii::app()->request->getPost('id'));
      $productId = $copier->copy(Yii::app()->request->getPost('withImages', false));

      if( !$productId )
        throw new CHttpException(500, 'Невозможно скопировать продукт');

      echo CJavaScript::jsonEncode(array(
        'url' => $this->createUrl('product/update', array('id' => $productId)),
      ));
      Yii::app()->end();
    }
  }

  public function actionUpdateAssignment($id = 0)
  {
    $response = array();
    $model = $id ? $this->loadModel($id) : new BProduct();
    $data = Yii::app()->request->getPost('BProduct');

    foreach($data['inputs'] as $key => $input)
    {
      $assignModel = $model->assignment ? Arr::reduce($model->assignment) : new BProductAssignment;
      $assignModel->setAttribute($data['attribute'], $data['value']);
      $response[$key] = $assignModel->renderAjaxHtml($model, $data['attribute'], $key);
    }

    echo CJavaScript::jsonEncode($response);
    Yii::app()->end();
  }

  public function actionUpdateTags($id)
  {
    $model = BProduct::model()->findByPk($id);
    $form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));

    $this->render('_tags', array('model' => $model, 'form' => $form));
  }

  public function setFetchData(CEvent $event)
  {

  }

  public function actionExport()
  {
    $map = [
      ['index' => 0, 'property' => 'id', 'header' => 'ID'],
      ['index' => 1, 'property' => 'sync_id', 'header' => 'SyncID'],
      ['index' => 3, 'property' => 'name', 'header' => 'Название'],
      ['index' => 4, 'property' => 'partition.name', 'header' => 'Основной раздел'],
      ['index' => 5, 'property' => 'section.name', 'header' => 'Раздел'],
      ['index' => 6, 'property' => 'type.name', 'header' => 'Тип'],
      ['index' => 7, 'property' => 'category.name', 'header' => 'Бренд'],
      ['index' => 8, 'property' => 'year.name', 'header' => 'Год'],
      ['index' => 9, 'property' => 'visible', 'header' => 'Видимость'],
      ['index' => 10, 'property' => 'special_price', 'header' => 'Спец. цена'],
      ['index' => 11, 'property' => 'sale', 'header' => 'Распродажа'],
      ['index' => 12, 'property' => 'hit', 'header' => 'Хит'],
      ['index' => 13, 'property' => 'action', 'header' => 'Акция'],
      ['index' => 14, 'property' => 'novelty', 'header' => 'Новинка'],
      ['index' => 15, 'property' => 'status_call', 'header' => 'Статус звоните'],
      ['index' => 16, 'property' => 'better_price', 'header' => 'Лучшая цена'],
      ['index' => 17, 'property' => 'rent', 'header' => 'Аренда'],
      ['index' => 18, 'property' => 'found_cheaper', 'header' => 'Найти дешевле'],
    ];
    $searchProvider = $this->createFilterModel()->search();

    $dataProvider = new BProductCsvCollection($searchProvider, $map);

    $path = Yii::getPathOfAlias('frontend') . '/../f/export/csv/export.csv';
    $csv = new BProductCsvWriter($path);
    $csv->open();
    set_time_limit(0);
    $csv->write($dataProvider->getHeader());
    foreach($dataProvider->getRows() as $product)
      $csv->write($product);
    $csv->close();
    $csv->render();
    Yii::app()->end();
  }

  /**
   * @param BProduct|CActiveForm $model
   *
   * @return mixed|void
   */
  protected function actionSave($model)
  {
    $assignmentModel = $model->assignment ? $model->assignment : array(new BProductAssignment);

    // привязанное событие будет выполняться в транзакции saveModels
    $model->getEventHandlers('onAfterSave')->insertAt(0, array($this, 'saveParameters'));
    $model->getEventHandlers('onAfterSave')->insertAt(1, array($this, 'saveProductAssignment'));

    $this->saveModels(array($model));

    $view = $model->asa('modificationBehavior') && !empty($model->parent) ? 'product.views.product.modification._modification_form' : '_form';

    $this->render($view, array(
      'model' => $model,
      'assignmentModel' => $assignmentModel,
    ));
  }

  protected function saveProductAssignment(CEvent $event)
  {
    $data = Yii::app()->request->getPost('BProduct');
    $model = BProductAssignment::model();
    $fields = $model->getFields();
    $assignments = Arr::extract($data, array_keys($fields));

    if( !empty($assignments) )
      $model->saveAssignments($event->sender, $assignments);
  }

  protected function saveParameters(CEvent $event)
  {
    $parameters = Yii::app()->request->getPost('BProductParamName');

    if( !empty($parameters) )
      BProductParam::model()->saveParameters($event->sender, $parameters);
  }

  protected function getModelsAllowedForSave()
  {
    return ['videos' => 'BProductVideo'];
  }
}