<?php
/*
 * 'frontend.components.clientScripts.Admitad' => [
 *   ['product', 'one', ArgillaEvents::BEFORE_RENDER => 'oneActionMethod'],
 *   ['product', '*', ArgillaEvents::BEFORE_RENDER => 'oneControllerMethod'],
 *   ['*', '*', ArgillaEvents::BEFORE_RENDER => 'anyActionMethod'],
 * ],
 */

return [
  /*'frontend.extensions.creditSystem.CreditSystemEventHandler' => [
    ArgillaEvents::ORDER_SUCCESS => 'doRedirectAfterSuccessOrder'
  ],*/

  //google tag manager
  '\\argilla\\ext\\tagmanager\\TagManagerService' => [
    ['index', 'index', ArgillaEvents::BEFORE_RENDER => 'eventIndexPage'],
    ['product', 'one',  ArgillaEvents::BEFORE_RENDER => 'eventProductPage'],
    ['product', 'section',  ArgillaEvents::BEFORE_RENDER => 'eventSectionPage'],
    ['product', 'type',  ArgillaEvents::BEFORE_RENDER => 'eventSectionPage'],
    ['order', 'firstStep',  ArgillaEvents::BEFORE_RENDER => 'eventOrderPage'],
    ['order', 'thirdStep',  ArgillaEvents::BEFORE_RENDER => 'eventOrderSuccess'],
  ],

  // обновление заказа в сторонних системах
  '\\argilla\\ext\\order\\services\\ExternalOrderService' => [
    ['*', '*', ArgillaEvents::ORDER_UPDATE => 'onOrderAfterUpdate'],
  ],
];