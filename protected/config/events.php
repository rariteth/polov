<?php

use argilla\modules\quiz\QuizService;

Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.models.product.ProductListFactory');

return [
  EventManager::CONTROLLER_BEFORE_RENDER => [
    new LoadPageEventListener(),
    new argilla\ext\retailCrm\handlers\RetailCrmDebugModeHandler()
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
    new \argilla\modules\discount\components\ProductListFetchDataHandler()
  ],
  QuizService::EVENT_QUIZ_SAVE => [
    new \argilla\modules\quiz\components\events\QuizEventHandler()
  ]
];