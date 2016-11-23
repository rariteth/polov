<?php
Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.extensions.creditSystem.CreditSystemEventHandler');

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
];