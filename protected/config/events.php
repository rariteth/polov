<?php

use argilla\modules\quiz\QuizService;

Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.models.product.ProductListFactory');
Yii::import('frontend.commands.ProductCommand');

return [
  EventManager::CONTROLLER_BEFORE_RENDER => [
    new LoadPageEventListener(),
    new argilla\ext\retailCrm\handlers\RetailCrmDebugModeHandler(),
    new \site\events\JsonLdOrganization()
  ],

  EventManager::ORDER_CREATED_ENDED_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler(),
  ],

  EventManager::CALLBACK_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmCallbackEventHandler()
  ],

  EventManager::FAST_ORDER_CREATED => [

  ],

  EventManager::FAST_ORDER_CREATED_ENDED_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::ORDER_REQUESTED_ENDED_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::ORDER_CREATED => [

  ],

  EventManager::ORDER_AFTER_UPDATE => [

  ],

  \argilla\ext\retailCrm\handlers\Events::MAKE_XML_OFFER => [
    new \site\events\RetailCrmOfferHandler()
  ],

  \argilla\ext\retailCrm\handlers\Events::MAKE_ORDER => [
    new \site\events\RetailCrmOrderHandler()
  ],

  ProductListFactory::PRODUCT_LIST_FETCH_DATA => [
    new \backend\modules\product\modules\feature\components\ProductListFetchDataHandler(),
    function(\League\Event\EventInterface $event,  $dataProvider = null, $productList) {
      if( Yii::app()->controller->route == 'product/icon' )
      {
        if( Yii::app()->request->getParam('icon') == 'novelties')
          unset($productList->sortingRange['novelty_up']);
        else if( Yii::app()->request->getParam('icon') == 'discounts' )
          unset($productList->sortingRange['action_up']);
      }
    }
  ],
  QuizService::EVENT_QUIZ_SAVE => [
    new \argilla\modules\quiz\components\events\QuizEventHandler()
  ],
  \argilla\elasticSearch\common\commands\ElasticSearchCommand::EVENT_NEED_INDEX_PRODUCTS_FACET => [
    function() {
      Yii::app()->getCommandRunner()->run(['bin/yiic' ,'es', 'indexFacet']);
    }
  ],
  ProductCommand::EVENT_NEED_UPDATE_PRODUCTS => [
    function() {
      Yii::app()->getCommandRunner()->run(['bin/yiic', 'product', 'updateProducts']);
    }
  ]
];