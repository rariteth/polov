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

  // admitad events
  'frontend.components.clientScripts.Admitad' => [
    ['index', 'index', ArgillaEvents::BEFORE_RENDER => 'onBeforeIndexRender'],
    ['product', 'one', ArgillaEvents::BEFORE_RENDER => 'onBeforeProductOneRender'],
    ['product', 'section', ArgillaEvents::BEFORE_RENDER => 'onBeforeProductSectionRender'],
    ['order', 'firstStep', ArgillaEvents::BEFORE_RENDER => 'onBeforeBasketFirstStep'],
    ['order', 'thirdStep', ArgillaEvents::BEFORE_RENDER => 'onBeforeThirdStepRender'],
  ],
  // обновление заказа в сторонних системах
  '\\argilla\\ext\\order\\services\\ExternalOrderService' => [
    ['*', '*', ArgillaEvents::ORDER_UPDATE => 'onOrderAfterUpdate'],
  ],
];