<?php

return [
  'controller.beforeRender' => [
    new TagManagerListener,
  ],

  'order.afterUpdate' => [
    new ExternalOrderListener,
  ],
];