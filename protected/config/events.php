<?php
Yii::import('frontend.components.event.listeners.*');
//Yii::import('frontend.extensions.creditSystem.CreditSystemEventHandler');
//Yii::import('frontend.extensions.promoCode.PromoCodeEventHandler');

return [
  'controller.beforeRender' => [
    new LoadPageEventListener(),
    new argilla\ext\retailCrm\handlers\RetailCrmDebugModeHandler()
    //new TagManagerListener,
    //new CreditSystemEventHandler,
  ],

  EventManager::ORDER_AFTER_RENDER => [
    //new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
    new argilla\ext\set\HookHandlerBeforeRetail()
  ],

  EventManager::CALLBACK_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmCallbackEventHandler()
  ],

  EventManager::FAST_ORDER_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::REQUEST_ORDER_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler()
  ],

  EventManager::ORDER_AFTER_CREATE => [
    new argilla\modules\score\handlers\ScoreCreateOrderEventHandler()
    //new PromoCodeEventHandler(),
    //new OperatorOrderListener(),
  ],

  EventManager::ORDER_AFTER_UPDATE => [
    new argilla\modules\score\handlers\ScoreUpdateOrderEventHandler()
  ],

  /*  EventManager::CALLBACK_SAVE => [
      new CallbackListener(),
    ],*/

  /*  'order.afterUpdate' => [
      new ExternalOrderListener(),
    ],*/

];