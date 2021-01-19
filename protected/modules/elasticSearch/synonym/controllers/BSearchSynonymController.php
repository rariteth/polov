<?php

namespace argilla\elasticSearch\synonym\controllers;

use argilla\elasticSearch\synonym\models\BSearchSynonym;
use BController;
use Yii;

class BSearchSynonymController extends BController implements \BackendMenuInterface
{
  public $position = 1100;

  public $name = 'Синонимы для поиска';

//  public $moduleMenu = 'BSearchSynonym';

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'searchSynonym',
      'label' => $this->name,
      'url' => '/backend/elasticSearch/searchSynonym',
      'active' => false,
      'position' => 1500,
      'icon' => ' fa-list-alt'
    ]);
  }

  public function actionIndex()
  {
    $model = BSearchSynonym::model()->findByPk(1);
    if ($attributes = Yii::app()->request->getPost(\CHtml::modelName(BSearchSynonym::class))) {
      $model->attributes = $attributes;
      $this->saveModel($model);
    }

    $this->render('index', ['model' => $model]);
  }
}