<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

class Status extends \argilla\order\entity\Status
{
  const EXPORT_STATUS_NOT_READY = 'notReady';

  const EXPORT_STATUS_WAITING = 'waiting';

  const EXPORT_STATUS_PROCESSING = 'processing';

  const EXPORT_STATUS_EXPORTED = 'exported';

  const ORDER_STATUS_CANCEL = 6;

  const ORDER_STATUS_DELIVERY = 9;

  const ORDER_STATUS_COMPLETE = 10;

  public function __construct()
  {
    $this->setDeleted(false);
    $this->setId(7);
    $this->setStatusExport(self::EXPORT_STATUS_WAITING);
    $this->setStatusForUser('');
  }
}