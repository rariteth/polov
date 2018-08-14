<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
use \argilla\collection\components\FCollection;
use argilla\collection\base\FCollectionElement;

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

    //$productList = $this->favorite->collection->getList();

    $data = array(
      'dataProvider' => new FArrayDataProvider($this->favorite->collection, ['pagination' => false]),
    );

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('/_favorite_header');
      $this->renderPartial('/_favorite_mobile_header');
      $this->renderPartial('favorite', $data);
      $this->forward('basket/ajax');
    }
    else
    {
      $this->render('favorite', $data);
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

    $this->renderPartial('/compare/_compare_header');
    $this->forward('basket/ajax');
  }

  protected function processFavoriteAction()
  {
    $request = Yii::app()->request;

    if( !$request->isAjaxRequest )
      return;

    $collection = $this->favorite->collection;
    $data = $request->getPost($collection->keyCollection);
    $action = $request->getPost('action');

    if( $data && $action )
    {
      switch($action)
      {
        case 'remove':
          $index = Arr::get($data, 'index');

          if( is_null($index) )
            $index = $collection->getIndex($data);

          if( is_null($index) || !$collection->exists($index) )
            throw new CHttpException(500, 'Данный продукт уже удален. Обновите страницу.');

          $collection->remove($index);
          break;

        case 'changeAmount':
          if( !$collection->exists($data['index']) )
            throw new CHttpException(500, 'Продукт не найден. Обновите страницу.');
          $amount = intval($data['amount']);
          $collection->changeAmount($data['index'], $amount > 0 ? $amount : 1);
          break;

        case 'changeItems':
          if( !$collection->exists($data['index']) )
            throw new CHttpException(500, 'Продукт не найден. Обновите страницу.');

          //$items = Arr::get($collection[$data['index']]->getCollectionElement()->toArray(), 'items', array());
          $items = $data;
          $collection->changeItems($data['index'], $items);
          break;

        case 'add':
          $data['items'] = [
            'check' => new FCollectionCustomParameter('Отметка', true),
          ];
          $collection->add($data);
          break;

        case 'removeAll':
          $collection->clear();
          break;

        case 'addComment':
        case 'toggleCheck':
          $index = Arr::get($data, 'index');
          if (!$collection->exists($index))
            throw new CHttpException(500, 'Продукт не найден. Обновите страницу.');

          $oldItems = $collection[$index]->getCollectionItems();
          if ($oldItems instanceof FCollection)
            $oldItems = $oldItems->toArray();
          if (!is_array($oldItems))
            $oldItems = array();

          switch ($action)
          {
            case 'addComment':
              $newItems = [
                //'comment' => Arr::get($data, 'value', ''),
                'comment' => new FCollectionCustomParameter('Комментарий', Arr::get($data, 'value', '')),
              ];
              break;
            case 'toggleCheck':
              $newItems = [
                //'check' => Arr::get($data, 'value', '')
                'check' => new FCollectionCustomParameter('Отметка', Arr::get($data, 'value', '')),
              ];
              break;
            default:
              $newItems = [];
          }

          $items = array_merge($oldItems, $newItems);
          $collection->changeItems($data['index'], $items);
          break;
      }
    }
  }
}