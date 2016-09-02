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
    $this->processFavoriteAction();
  }

  public function actionIndex()
  {
    $productList = $this->favorite->getList();

    if( Yii::app()->request->isAjaxRequest )
    {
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
    foreach($this->favorite->toArray() as $item)
    {
      if( !$this->basket->getIndex($item) )
        $this->basket->add($item);
    }
    $this->favorite->clear();

    $this->forward('basket/ajax');
  }

  public function actionMergeWithCompare()
  {
    foreach($this->favorite->toArray() as $item)
    {
      if( !$this->compare->getIndex($item) )
        $this->compare->add($item);
    }

    $this->renderPartial('/compare/_compare_header');
    $this->forward('basket/ajax');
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
            $index = $this->favorite->getIndex($data);
          $this->favorite->remove($index);
        break;

        case 'add':
          if( !$this->favorite->isInCollection($data) )
          {
            $this->favorite->add($data);
          }
        break;
      }
    }
  }
}