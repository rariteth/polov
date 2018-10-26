<?php
Yii::import('frontend.components.event.listeners.*');

return [
  'controller.beforeRender' => [
    new LoadPageEventListener(),
    //new argilla\ext\retailCrm\handlers\RetailCrmDebugModeHandler()
  ],

  EventManager::ORDER_AFTER_RENDER => [
    //new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler(),
    new argilla\ext\sbrf\OrderEventHandler()
  ],

  EventManager::CALLBACK_AFTER_RENDER => [
    //new argilla\ext\retailCrm\handlers\RetailCrmCallbackEventHandler()
  ],

  EventManager::FAST_ORDER_AFTER_CREATE => [

  ],

  EventManager::FAST_ORDER_AFTER_RENDER => [
    //new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::REQUEST_ORDER_AFTER_RENDER => [
    //new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::ORDER_AFTER_CREATE => [

  ],

  EventManager::ORDER_AFTER_UPDATE => [

  ],

  EventManager::CONTROLLER_BEFORE_RENDER => [

  ]
];