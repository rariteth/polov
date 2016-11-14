<?php
Yii::import('frontend.components.event.listeners.*');
Yii::import('frontend.extensions.creditSystem.CreditSystemEventHandler');

return [
  'controller.beforeRender' => [
    new TagManagerListener,
    new CreditSystemEventHandler,
  ],

  'order.afterUpdate' => [
    new ExternalOrderListener,
  ],
];