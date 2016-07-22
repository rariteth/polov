<?php
/**
 * @author Artyom Panin <panin@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.components.remainders.*');

class BOfferController extends BController
{
  public $name = 'Опции';

  public $modelClass = 'BOffer';

  public $showInMenu = true;

  public $position = 12;

  public function actionIndex()
  {
    $model = $this->createFilterModel();
    $dataProvider = $model->search();
    $dataProvider->attachEventHandler('onAfterFetchData', function(CEvent $e){
      /**
       * @var BActiveDataProvider $self
       */
      $self = $e->sender;

      $remainderManager = new RemainderManager();

      $offers = $self->getData();
      $remainderManager->setRemindersForOffers($offers);

      foreach($offers as $offer)
      {
        $offer->remainderList = $remainderManager->createByOffers(array($offer));
      }
    });

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
    ));
  }

  protected function actionSave($model)
  {
    $model->product_id = Yii::app()->request->getQuery('product_id', $model->product_id);
    parent::actionSave($model);
  }

  /**
   * @param BOffer $model
   */
  protected function redirectAfterSave($model)
  {
    Yii::app()->user->setFlash('success', 'Запись успешно '.($model->isNewRecord ? 'создана' : 'сохранена').'.');

    if( Yii::app()->request->getParam('action') && Yii::app()->request->getParam('action') == 'index' )
    {
      $this->redirect(array('/product/product/update', 'id' => $model->product_id));
    }

    parent::redirectAfterSave($model);
  }
}