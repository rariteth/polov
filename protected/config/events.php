<?php
Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.extensions.creditSystem.CreditSystemEventHandler');
Yii::import('frontend.extensions.promoCode.PromoCodeEventHandler');

return [
  'controller.beforeAction' => [
    new AdmitadUidListener,
  ],
  'controller.beforeRender' => [
    new TagManagerListener,
    new AdmitadTagManager,
    new CreditSystemEventHandler,
  ],

  'order.afterUpdate' => [
    new ExternalOrderListener,
  ],

  EventManager::CALLBACK_SAVE => [
    new CallbackListener,
  ],

  EventManager::ORDER_AFTER_CREATE => [
    new PromoCodeEventHandler
  ]
];