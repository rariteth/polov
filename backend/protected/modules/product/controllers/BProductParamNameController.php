<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.controllers
 */
class BProductParamNameController extends BController
{
  public $position = 80;

  public $name = 'Параметры';

  public $modelClass = 'BProductParamName';

  /**
   * @throws Exception
   */
  public function actionIndex()
  {
    $model = $this->createFilterModel();

    $parameterManager = new ParameterManager();
    $filterAttributesFromPost = Yii::app()->request->getParam(CHtml::modelName(ParameterFilter::class));
    $filterAttributes = Arr::extract($filterAttributesFromPost, array_merge($this->getStructureChain(), ['common']));
    $parameterManager->getFilter()->setValues($filterAttributes);

    $criteria = new CDbCriteria();
    $otherFilterParams = Yii::app()->request->getParam(CHtml::modelName(BProductParamName::class), []);
    foreach($otherFilterParams as $attribute => $value)
    {
      $criteria->compare($attribute, $value);
    }
    $dataProvider = $parameterManager->getGridDataProvider($criteria);

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
      'structureColumn' => $parameterManager->getFilter()->createColumn(),
    ));
  }

  public function actionCreate()
  {
    $model = new $this->modelClass;
    $model->parent = Yii::app()->request->getQuery('parent', BProductParamName::ROOT_ID);
    $this->actionSave($model);
  }

  public function actionUpdate($id)
  {
    $this->actionSave($this->loadModel($id));
  }

  public function actionDeleteVariant()
  {
    if( Yii::app()->request->isAjaxRequest )
    {
      $id = Yii::app()->request->getPost('id');
      $model = BProductParamVariant::model()->findByPk($id);
      $result = $model->delete();

      if( !$result )
        throw new CHttpException(500, 'Не могу удалить запись.');
    }
    else
      throw new CHttpException(500, 'Некорректный запрос.');
  }

  /**
   * @throws CDbException
   * @throws CException
   * @throws Http404Exception
   */
  public function actionChangeParamType()
  {
    if( !Yii::app()->request->isAjaxRequest )
      throw new Http404Exception();

    $paramNameId = Yii::app()->request->getParam('id');
    $newType = Yii::app()->request->getParam('type');

    $productParam = BProductParamName::model()->findByPk($paramNameId);

    if($productParam->type != $newType)
    {
      $paramManager = new ParamManager();
      if( $newType == ParamManager::TYPE_TEXT )
      {
        $paramManager->transformParamToText($productParam->id);
      }
      else if( $productParam->type == ParamManager::TYPE_CHECKBOX && in_array($newType, [ParamManager::TYPE_SELECT, ParamManager::TYPE_RADIO]) )
      {
        if( $productIdWithMultipleParameters = $paramManager->getProductIdWithMultipleParams($productParam->id) )
        {
          echo json_encode([
            'status' => 'failed',
            'message' => 'Данный параметр имеет множестпунные привязки в продуктах: '.implode(',', $productIdWithMultipleParameters)
          ]);
          Yii::app()->end();
        }

        $paramManager->changeTypeOnly($paramNameId, $newType);
      }
      else if( $productParam->type == ParamManager::TYPE_TEXT && in_array($newType, [ParamManager::TYPE_CHECKBOX, ParamManager::TYPE_RADIO, ParamManager::TYPE_SELECT]) )
      {
        $paramManager->transformTextParamTo($productParam->id, $newType);
      }
      else
      {
        $paramManager->changeTypeOnly($paramNameId, $newType);
      }

      echo json_encode([
        'status' => 'success'
      ]);
    }
  }

  /**
   * @param BActiveRecord $model
   *
   * @throws CDbException
   * @throws CHttpException
   */
  protected function actionSave($model)
  {
    if( $model->isGroup() )
    {
      $this->saveGroup($model);

      return;
    }

    $this->saveModels(array($model));
    $this->render('_form', array(
      'model' => $model,
    ));
  }

  protected function saveGroup($model)
  {
    $assignmentModel = $model->assignment ? $model->assignment : new BProductParamAssignment();

    if( Yii::app()->request->isPostRequest )
    {
      $attributeNames = array_map(function ($value) {
        return AssignmentHelper::typeToField($value);
      }, $this->getStructureChain());

      $attributesFromPost = Yii::app()->request->getParam(CHtml::modelName($assignmentModel));
      $attributes = Arr::extract($attributesFromPost, $attributeNames);
      $assignmentModel->setAttributes($attributes, false);
      $this->saveModels(array($model, $assignmentModel));
    }

    $this->render('_form', array(
      'model' => $model,
      'assignmentModel' => $assignmentModel,
    ));
  }

  protected function getModelsAllowedForSave()
  {
    return array('variants' => 'BProductParamVariant');
  }

  public function getStructureChain()
  {
    return ProductModuleConfig::getInstance()->getParameterFilterChain();
  }
}