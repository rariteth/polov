<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class ActionController extends FController
{
  public function actionIndex()
  {
    $this->render('index', array(
      'actions' => Action::model()->active()->findAll(),
    ));
  }

  public function actionPartition($partition)
  {
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));
    if( !$model )
      throw new Http404Exception();

    $this->render('index', array(
      'actions' => Action::model()->active()->partition($model->id)->findAll(),
    ));
  }

  public function actionOne($url)
  {
    $model = Action::model()->active()->findByAttributes(array('url' => $url));

    if( $model === null )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      'Акции' => array('action/partition', 'partition' => $model->partition->url),
      $model->name
    );

    $actions = Action::model()->active()->partition($model->partition->id)->last()->findAll();

    $this->render('action', array(
      'model' => $model,
      'actions' => $actions,
    ));
  }
}