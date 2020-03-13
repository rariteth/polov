<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\handlers;

use argilla\order\repository\OrderRepository;
use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

class RetailCrmOrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \argilla\order\entity\Order $param
   *
   * @throws \CException
   */
  public function handle(EventInterface $event, $param = null)
  {
    $retailCrmManager = new RetailCrmApi(true);
    $retailCrmManager->createOrder($param);

    if( $param->getRetailCrmId() )
    {
      $repository = new OrderRepository();
      $repository->updateOrder($param);
    }
  }
}