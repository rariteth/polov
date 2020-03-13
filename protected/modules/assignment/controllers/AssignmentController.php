<?php

namespace argilla\modules\assignment\controllers;

use argilla\modules\assignment\components\AssignmentFilter;
use argilla\modules\assignment\components\AssignmentTreeManager;
use argilla\modules\assignment\models\Assignment;
use Yii, Arr, ProductModuleConfig, BActiveForm;

Yii::import('backend.controllers.BController');

class AssignmentController extends \BController
{
  public $name = 'Привяки к разделам';

  public $modelClass = Assignment::class;

  public $structureTree = [
    ['partition', 'section'],
    ['category']
  ];

  public function beforeAction($action)
  {
    if( !Yii::app()->request->isAjaxRequest )
      Yii::app()->breadcrumbs->show();

    return parent::beforeAction($action);
  }

  /**
   * @throws \Exception
   */
  public function actionIndex()
  {
    $model = $this->createFilterModel();
    $structureChain = Arr::mergeLevel2($this->structureTree);

    //ProductModuleConfig::getInstance()->getParameterFilterChain();
    //$filterAttributesFromPost = Yii::app()->request->getParam(\CHtml::modelName(\Utils::getBaseName(AssignmentFilter::class)));
    //$filterAttributes = Arr::extract($filterAttributesFromPost, $structureChain);
    //$structureColumns = [];

    $filter = new AssignmentFilter($structureChain);
    //$structureColumns[] = $filter->createGroup('g1', ['section', 'type'], $filterAttributesFromPost);
    //$structureColumns[] = $filter->createGroup('g2', ['category'], $filterAttributesFromPost);

    $filterAttributesFromPost = Yii::app()->request->getParam(\CHtml::modelName(\Utils::getBaseName(AssignmentFilter::class)));
    $filterAttributes = Arr::extract($filterAttributesFromPost, $structureChain);
    $filter->setValues($filterAttributes);
    $structureColumns = [];

    array_map(function(array $structure) use(&$structureColumns, $filter) {
      $structureColumns[] = $filter->createColumn($structure);
    }, $this->structureTree);


    $criteria = $filter->getAssignmentCriteria();
    $criteria->compare('model', $this->modelClass);
    $assignments = Arr::indexBy(Assignment::model()->findAll($criteria), 'primary_key');

    $criteria = new \CDbCriteria();
    $criteria->addInCondition('t.id', array_keys($assignments));
    $dataProvider = $model->search($criteria);

    $assignmentManager = new AssignmentTreeManager();
    $assignmentManager->setStructureFields($dataProvider, $assignments, $structureChain);

    $this->render('index', [
      'model' => $model,
      'dataProvider' => $dataProvider,
      'structureColumns' => $structureColumns
    ]);
  }

  /**
   * @throws \Exception
   */
  public function actionCreate()
  {
    $model = new $this->modelClass;
    $model->setAttributes(Yii::app()->request->getParam(\CHtml::modelName($model)));
    $assignedModel = new Assignment();
    $assignedModel->setAttributes(Yii::app()->request->getParam(\CHtml::modelName($assignedModel)), false);

    $this->performAjaxValidation($model);

    if( Yii::app()->request->isPostRequest && BActiveForm::validate([$model]) )
    {
      $model->save();
      $assignedModel->setModel($model);
      $assignedModel->save();
      $this->redirectAfterSave($model);
    }

    $this->renderForm('form', [
      'model' => $model,
      'assignmentModel' => $assignedModel
    ]);
  }

  /**
   * @param $id
   *
   * @throws \Exception
   */
  public function actionUpdate($id)
  {
    $model =  $this->modelClass::model()->findByPk($id);
    if( $attributes = Yii::app()->request->getParam(\CHtml::modelName($model)) )
      $model->setAttributes($attributes);

    $assignmentModel = Assignment::model()->findByModel($model);

    $assignmentAttributes = Yii::app()->request->getParam(\CHtml::modelName($assignmentModel));
    if( $assignmentAttributes )
      $assignmentModel->setAttributes($assignmentAttributes, false);

    $this->performAjaxValidation($model);

    if( Yii::app()->request->isPostRequest && \BActiveForm::validate([$model]) )
    {
      $model->save();
      $assignmentAttributes = array_combine($assignmentModel->tableSchema->getColumnNames(), $assignmentModel->tableSchema->getColumnNames());
      unset($assignmentAttributes['id'], $assignmentAttributes['table'], $assignmentAttributes['primary_key'], $assignmentAttributes['visible']);
      $assignmentAttributes = Arr::extract(Yii::app()->request->getParam(\CHtml::modelName($assignmentModel)), $assignmentAttributes);
      if( $assignmentAttributes )
        $assignmentModel->setAttributes($assignmentAttributes, false);

      $assignmentModel->setModel($model);
      $assignmentModel->save();
      $this->redirectAfterSave($model);
    }

    $this->renderForm('form', [
      'model' => $model,
      'assignmentModel' => $assignmentModel
    ]);
  }

  /**
   * @param $view
   * @param array $data
   * @param string $layout
   *
   * @throws \Exception
   */
  public function renderForm($view, $data = [], $layout = 'layout_form')
  {
    $this->render($layout, ['view' => $view, 'data' => $data]);
  }
}