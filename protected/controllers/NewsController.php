<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class NewsController extends FController
{
  public function actionOne($url)
  {
    $model = News::model()->findByAttributes(array('url' => $url));

    if( !$model || !$model->section )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      $model->section->name => array('news/section', 'section' => $model->section->url),
      $model->name
    );

    $this->render('news', array(
      'model' => $model,
    ));
  }

  public function actionSection($section)
  {
    $sectionModel = NewsSection::model()->findByAttributes(array('url' => $section));

    if( !$sectionModel )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      $sectionModel->name,
    );

    $criteria = new CDbCriteria();
    $criteria->compare('section_id', $sectionModel->id);

    $dataProvider = new FActiveDataProvider('News', array(
      'criteria' => $criteria,
    ));

    $this->render('section', array(
      'section' => $sectionModel,
      'dataProvider' => $dataProvider,
      'sections' => NewsSection::model()->findAll(),
    ));
  }
}