<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\set;

use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

class HookHandlerBeforeRetail extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \argilla\order\domains\Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    $retailCrmManager = new RetailCrmApi(true);
    $dataManager = new RetailCrmDataManagerForSet();
    $retailCrmManager->setDataManager($dataManager);
    $retailCrmManager->createOrder($param);
  }
}