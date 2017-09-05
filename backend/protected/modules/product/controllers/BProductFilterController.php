<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.product.components.facet.FilterRange');

class BProductFilterController extends BController
{
  public $position = 500;

  public $name = 'Фильтр продуктов';

  public $modelClass = 'BFacetParameter';

  public function actionCreate()
  {
    $model = new $this->modelClass;
    $model->attributes = Yii::app()->request->getQuery(get_class($model));

    $this->actionSave($model);
  }

  /**
   * @param $id
   * @param string $modelClass
   *
   * @return mixed
   * @throws CHttpException
   */
  public function loadModel($id, $modelClass = null)
  {
    $class = $modelClass ? $modelClass : $this->modelClass;
    $model = $class::model()->findByPk($id);

    if( $model === null )
      throw new CHttpException(404, 'The requested page does not exist.');

    return $model;
  }
}