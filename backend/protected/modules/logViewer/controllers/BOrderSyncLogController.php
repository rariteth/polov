<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BOrderSyncLogController extends BBaseLogViewController
{
  public $enabled = true;

  public $position = 30;

  public $logDirPath = 'protected/runtime';

  public $name = 'Заказы от партнеров';

  public $logFileName = 'sync-orders.log';

  public $showBy = 300;
}