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
  private $currentPartition;

  public function getCurrentPartition()
  {
    return $this->currentPartition;
  }

  public function actionOne($url)
  {
    $model = News::model()->findByAttributes(array('url' => $url));

    if( !$model || !$model->partition || !$model->section )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $model->partition->id;
    $this->activeUrl = array(
      array('product/partition', 'partition' => $model->partition->url),
    );

    $this->breadcrumbs = array(
      $model->partition->name => array('news/partition', 'partition' => $model->partition->url),
      $model->section->name => array('news/section', 'partition' => $model->partition->url, 'section' => $model->section->url),
      $model->name
    );

    $this->render('news', array(
      'model' => $model,
    ));
  }

  public function actionSection($partition, $section)
  {
    $partitionModel = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $sectionModel = NewsSection::model()->findByAttributes(array('url' => $section));

    if( !$partitionModel || !$sectionModel )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      $partitionModel->name => array('news/partition', 'partition' => $partitionModel->url),
      $sectionModel->name,
    );

    $this->currentPartition = $partitionModel->id;
    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('partition_id', $partitionModel->id);
    $criteria->compare('section_id', $sectionModel->id);

    $dataProvider = new FActiveDataProvider('News', array(
      'criteria' => $criteria,
    ));

    $this->render('section', array(
      'partition' => $partitionModel,
      'section' => $sectionModel,
      'dataProvider' => $dataProvider,
      'sections' => NewsSection::model()->findByPartition($partitionModel->id),
    ));
  }

  public function actionPartition($partition)
  {
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));

    if( $model === null )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array($model->name);

    $this->currentPartition = $model->id;
    $this->activeUrl = array(
      array('product/partition', 'partition' => $model->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('partition_id', $model->id);

    $dataProvider = new FActiveDataProvider('News', array(
      'criteria' => $criteria,
    ));

    $this->render('section', array(
      'partition' => $model,
      'dataProvider' => $dataProvider,
      'sections' => NewsSection::model()->findByPartition($model->id),
    ));
  }
}