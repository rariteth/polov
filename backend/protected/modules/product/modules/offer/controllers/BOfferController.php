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

    // Генерация второй части названия на основе параметров
    $model->getEventHandlers('onAfterSave')->add( function(CEvent $event) {
      $suffix = [];
      /** @var BOffer $model */
      $model = $event->sender;
      $parameterManager = new ParameterManager();
      $dataProvider = $parameterManager->getOfferDataProvider($model->product->id, $model->id);
      foreach($dataProvider->getData() as $parameter)
      {
        if( $parameter->parent == 1)
          continue;

        if( empty($parameter->value) )
          continue;

        $variantList = CHtml::listData($parameter->variants, 'id', 'name');
        $value = array_map(function ($item) use($variantList) {
          return $variantList[$item];
        }, $parameter->value);

        $suffix[] = implode(': ', [$parameter->name, implode(' / ', $value)]);
      }

      if( !empty($suffix) )
        BOffer::model()->updateByPk($model->id, ['name_suffix' => mb_strtolower(implode(', ', $suffix))]);
    });

    $model->getEventHandlers('onAfterSave')->add( function(CEvent $event) {
      /** @var BOffer $model */
      $model = $event->sender;

      $dao = new DaoOffer();
      $offerIdList = array_keys($dao->getOffersByAttributes(['product_id' => $model->product_id], false, 'id'));

      $daoParameter = new DaoOfferParameter();
      $parameterList = $daoParameter->getParametersByAttributes(['offer_id' => $offerIdList]);

      $paramNameIdList = array_keys($daoParameter->getParametersNameByAttributes(['use_in_offer' => 1], false, 'id'));

      $parameterData = array_map(function($item) use($model) {
        unset($item['id'], $item['offer_id']);
        $item['product_id'] = $model->product_id;
        return $item;
      }, $parameterList);

      if( !empty($paramNameIdList) )
      {
        $daoProductParameter = new DaoParameter();
        $daoProductParameter->replaceParameters($parameterData, [$model->product_id], $paramNameIdList);
      }
    });

    $model->product_id = Yii::app()->request->getQuery('product_id', $model->product_id);
    parent::actionSave($model);
  }
  
  public function actionToggle($id, $attribute)
  {
    $action=$this->createActionFromMap($this->actions(),'toggle','toggle');
    $action->run($id, $attribute);
    
    $model = $this->loadModel($id);
    $productUpdateManager = new ProductUpdateManager();
    $productUpdateManager->updateByProductIdList(array($model->product_id));
    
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