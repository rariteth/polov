<?php
Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.extensions.creditSystem.CreditSystemEventHandler');
Yii::import('frontend.extensions.promoCode.PromoCodeEventHandler');

return [
  'controller.beforeAction' => [
    new \argilla\marketing\admitad\VisitorListener,
    new \argilla\marketing\actionpay\VisitorListener,
  ],

  'controller.beforeRender' => [
    new TagManagerListener,
    new CreditSystemEventHandler,
    new \argilla\marketing\admitad\TagManager,
    new \argilla\marketing\kelko\TagManager,
    new \argilla\marketing\actionpay\TagListener,
  ],

  'order.afterUpdate' => [
    new ExternalOrderListener,
    new \argilla\marketing\actionpay\PostbackListener,
    new \argilla\marketing\advertise\PostbackListener,
  ],

  EventManager::CALLBACK_SAVE => [
    new CallbackListener,
  ],

  EventManager::ORDER_AFTER_CREATE => [
    new PromoCodeEventHandler,
    new OperatorOrderListener,
  ]
];