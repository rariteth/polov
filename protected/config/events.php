<?php
Yii::import('frontend.components.event.listeners.*');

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
    new \site\polov\events\RetailCrmOfferHandler()
  ],

  \argilla\ext\retailCrm\handlers\Events::MAKE_ORDER => [
    new \site\polov\events\RetailCrmOrderHandler
  ]
];