<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\handlers;

use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use Callback;

class RetailCrmDebugModeHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param Callback $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    $retailCrmManager = new RetailCrmApi();
    $retailCrmManager->checkDebugMode();
  }
}
