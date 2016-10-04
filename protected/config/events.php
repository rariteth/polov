<?php
return [
  'frontend.extensions.creditSystem.CreditSystemEventHandler' => [
    ArgillaEvents::ORDER_SUCCESS => 'doRedirectAfterSuccessOrder'
  ]
];