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
  public $name = 'Предложения';

  public $modelClass = 'BOffer';

  public $showInMenu = true;

  public $position = 12;

  public function actionIndex()
  {
    /**
     * @var BOffer $model
     */
    $model = $this->createFilterModel();
    $dataProvider = $model->search();
    $dataProvider->attachEventHandler('onAfterFetchData', function(CEvent $e) use($model) {
      /**
       * @var BActiveDataProvider $self
       * @var BOffer[] $offers
       */
      $self = $e->sender;
      $offers = $self->getData();

      if( $model->asa('remainderBehavior') )
      {
        $model->getRemainderManager()->setRemindersForOffers($offers);
        foreach($offers as $offer)
        {
          $offer->setRemainderList($model->getRemainderManager()->createRemainderListByOffers(array($offer)));
        }
      }
    });

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
    ));
  }

  protected function actionSave($model)
  {
    $model->getEventHandlers('onAfterSave')->insertAt(0, array($this, 'saveParameters'));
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

  protected function saveParameters(CEvent $event)
  {
    $parameters = Yii::app()->request->getPost('BProductParamName');

    if( !empty($parameters) )
      BOfferParam::model()->saveParameters($event->sender, $parameters);
  }
}