<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.product.modules.elastic.components.ElasticAttributeHelper');

class BSimilarItemController extends BController
{
  public $showInMenu = false;

  public $name = 'Критерия похожести';

  public $enabled = true;

  public $modelClass = 'BSimilarItem';

  public function actionHelper()
  {
    $type = Yii::app()->request->getParam('type');
    $parameter = Yii::app()->request->getParam('parameter');

    echo $this->getHelperData($type, $parameter);
  }

  public function actionUpdate($id)
  {
    $model = $this->loadModel($id);
    $this->saveModels([$model]);
    $this->render('_form', [
      'model' => $model,
      'helperContent' => $this->getHelperData($model->field_type, $model->parameter)
    ]);
  }

  protected function getHelperData($type, $parameter)
  {
    $attrHelper = new ElasticAttributesHelper();

    $list = [];
    switch($type)
    {
      case 'product':
        $list = $attrHelper->getProductAttributes($parameter);
      break;

      case 'assignment':
        $list = $attrHelper->getAssignmentAttributes($parameter);
      break;

      case 'parameter':
        $list = $attrHelper->getParameterAttributes($parameter);
      break;
    }

    return $this->renderPartial('helper', [
      'type' => $type,
      'list' => $list,
    ], true);
  }
}