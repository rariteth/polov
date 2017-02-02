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
  private $currentPartition;

  public function getCurrentPartition()
  {
    return $this->currentPartition;
  }

  public function actionPartition($partition)
  {
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));
    if( !$model )
      throw new Http404Exception();

    $this->currentPartition = $model->id;
    $this->activeUrl = array(
      array('product/partition', 'partition' => $model->url),
    );

    $actions = Action::model()->active()->partition($model->id)->findAll();

    if( empty($actions) )
      throw new Http404Exception();

    $this->render('index', array(
      'actions' => $actions,
    ));
  }

  public function actionOne($url)
  {
    /**
     * @var Action
     */
    $model = Action::model()->active()->findByAttributes(array('url' => $url));

    if( $model === null )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      'Акции' => array('action/partition', 'partition' => $model->partition->url),
      $model->name
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $model->partition->url),
    );

    $this->currentPartition = $model->partition->id;
    $actions = $model->active()->partition($model->partition->id)->last()->findAll();

    $this->render('action', array(
      'model' => $model,
      'actions' => $actions,
      'dataProvider' => $model->getDataProvider(Action::PRODUCTS_LIMIT),
    ));
  }
}