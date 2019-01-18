<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

namespace argilla\modules\news\controllers;

use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
use CDbCriteria;
use CHttpException;
use FActiveDataProvider;
use Yii, FController;

Yii::import('frontend.components.FController');

class NewsController extends FController
{
  /**
   * @param $url
   *
   * @throws CHttpException
   * @throws \CException
   */
  public function actionOne($url)
  {
    $model = News::model()->findByAttributes(['url' => $url]);

    if( !$model || !$model->section )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      $model->section->name => ['news/section', 'section' => $model->section->url],
      $model->name
    ];

    $this->render('news', array(
      'model' => $model,
    ));
  }

  /**
   * @param $section
   *
   * @throws CHttpException
   * @throws \CException
   */
  public function actionSection($section)
  {
    $sectionModel = NewsSection::model()->findByAttributes(['url' => $section]);

    if( !$sectionModel )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      $sectionModel->name,
    ];

    $criteria = new CDbCriteria();
    $criteria->compare('section_id', $sectionModel->id);
    $criteria->compare('visible', 1);
    $criteria->order = 'date DESC, position ASC';

    $dataProvider = new FActiveDataProvider(News::class, [
      'criteria' => $criteria,
    ]);

    $this->render('section', [
      'section' => $sectionModel,
      'dataProvider' => $dataProvider,
      'sections' => NewsSection::model()->findAll(),
    ]);
  }
}