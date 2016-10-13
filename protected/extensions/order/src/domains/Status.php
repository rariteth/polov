<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

class Status extends \argilla\ext\order\entity\Status
{
  public function __construct()
  {
    $this->setDeleted(false);
    $this->setId(7);
    $this->setStatusExport('wait');
    $this->setStatusForUser('');
    $this->setName('Ожидает согласования');
    $this->setSysname('N');
    $this->setVisible(true);
  }
}