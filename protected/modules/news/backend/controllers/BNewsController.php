<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.news.controllers
 */
namespace argilla\modules\news\backend\controllers;

use argilla\modules\news\backend\models\BNews;
use argilla\modules\news\backend\models\BNewsSection;
use Yii, BController;
Yii::import('backend.controllers.BController');

class BNewsController extends BController
{
  public $name = 'Новости';

  public $modelClass = \argilla\modules\news\backend\models\BNews::class;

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
}