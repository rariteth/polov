<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.news.controllers
 */
namespace argilla\modules\news\controllers;

use argilla\modules\news\models\BNews;
use argilla\modules\news\models\BNewsSection;
use argilla\modules\news\models\News;
use CHtml;
use Yii, BController;

Yii::import('backend.controllers.BController');

class BNewsController extends BController
{
  public $name = 'Новости';

  public $modelClass = \argilla\modules\news\models\BNews::class;

  public $position = 10;

  public function actionReview()
  {
    /** @var BNews  $model */
    $model = $this->createFilterModel();
    $model->section_id = BNewsSection::ID_REVIEW;

    $dataProvider = $model->search();

    $this->render('index', [
      'model' => $model,
      'dataProvider' => $dataProvider,
    ]);
  }

  public function actionCreate()
  {
    /** @var \argilla\modules\news\models\BNews $model */
    $model = new $this->modelClass;
    $model->attributes = Yii::app()->request->getQuery(CHtml::modelName(get_class($model)));

    $sql = 'SELECT MAX(position) as max_position FROM '.News::table();
    $result = Yii::app()->db->schema->commandBuilder->createSqlCommand($sql)->queryRow();
    $position = $result['max_position'] + 10;
    $model->setAttribute('position', $position);

    $this->actionSave($model);
  }
}