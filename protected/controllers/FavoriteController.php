<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class FavoriteController extends FController
{
  public function init()
  {
    parent::init();
    $this->processFavoriteAction();
  }

  public function actionIndex()
  {
    $this->breadcrumbs = array('Избранное');

    $productList = $this->favorite->collection->getList();

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('//favorite/_favorite_header');
      $this->renderPartial('favorite', ['dataProvider' => $productList->getDataProvider()]);
      $this->forward('basket/ajax');
    }
    else
    {
      $this->render('favorite', ['dataProvider' => $productList->getDataProvider()]);
    }
  }

  public function actionMergeWithBasket()
  {
    foreach($this->favorite->collection->toArray() as $item)
    {
      if( !$this->basket->collection->getIndex($item) )
        $this->basket->collection->add($item);
    }
    $this->favorite->clear();

    $this->forward('basket/ajax');
  }

  public function actionMergeWithCompare()
  {
    foreach($this->favorite->collection->toArray() as $item)
    {
      if( !$this->compare->collection->getIndex($item) )
        $this->compare->collection->add($item);
    }

    $this->renderPartial('//compare/_compare_header');
    $this->forward('basket/ajax');
  }

  public function actionClear()
  {
    $this->favorite->collection->clear();
    $this->redirect(Yii::app()->user->returnUrl);
  }

  protected function processFavoriteAction()
  {
    $request = Yii::app()->request;

    if( !$request->isAjaxRequest )
      return;

    $data = $request->getPost($this->favorite->keyCollection);
    $action = $request->getPost('action');

    if( $data && $action )
    {
      switch($action)
      {
        case 'remove':
          $index = Arr::get($data, 'index');
          if( !$index )
            $index = $this->favorite->collection->getIndex($data);
          $this->favorite->collection->remove($index);
          break;

        case 'add':
          if( !$this->favorite->collection->isInCollection($data) )
          {
            $this->favorite->collection->add($data);
          }
          break;
      }
    }
  }
}