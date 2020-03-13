<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\order\entity;

use argilla\order\factory\ConfigurationTrait;

class Status
{
  use ConfigurationTrait;
  use GetSetTrait;

  const EXPORT_STATUS_NOT_READY = 'notReady';

  const EXPORT_STATUS_WAITING = 'waiting';

  const EXPORT_STATUS_PROCESSING = 'processing';

  const EXPORT_STATUS_EXPORTED = 'exported';

  const ORDER_STATUS_CANCEL = 6;

  const ORDER_STATUS_DELIVERY = 5;

  const ORDER_STATUS_COMPLETE = 7;

  /** @var  bool */
  protected $deleted;

  /** @var integer */
  protected $id;

  /** @var string */
  protected $statusExport;

  /** @var string */
  protected $statusForUser;

  /** @var string */
  protected $name;

  /** @var string */
  protected $sysname;

  /** @var boolean */
  protected $visible;

  public function __construct()
  {
    $this->setDeleted(false);
    $this->setId(1);
    $this->setStatusExport(self::EXPORT_STATUS_WAITING);
    $this->setStatusForUser('');
  }

  /**
   * @return boolean
   */
  public function isDeleted()
  {
    return $this->deleted;
  }

  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param string $name
   *
   * @return Status
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @return string
   */
  public function getSysname()
  {
    return $this->sysname;
  }

  /**
   * @param string $sysname
   *
   * @return Status
   */
  public function setSysname($sysname)
  {
    $this->sysname = $sysname;

    return $this;
  }

  /**
   * @return boolean
   */
  public function isVisible()
  {
    return $this->visible;
  }

  /**
   * @param boolean $visible
   *
   * @return Status
   */
  public function setVisible($visible)
  {
    $this->visible = (bool)$visible;

    return $this;
  }

  /**
   * @param boolean $deleted
   *
   * @return Status
   */
  public function setDeleted($deleted)
  {
    $this->deleted = (bool)$deleted;

    return $this;
  }

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param int $id
   *
   * @return Status
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }

  /**
   * @return string
   */
  public function getStatusExport()
  {
    return $this->statusExport;
  }

  /**
   * @param string $statusExport
   *
   * @return Status
   */
  public function setStatusExport($statusExport)
  {
    $this->statusExport = $statusExport;

    return $this;
  }

  /**
   * @return string
   */
  public function getStatusForUser()
  {
    return $this->statusForUser;
  }

  /**
   * @param string $statusForUser
   *
   * @return Status
   */
  public function setStatusForUser($statusForUser)
  {
    $this->statusForUser = $statusForUser;

    return $this;
  }

  public function setStatusDeleted($status)
  {
    $this->deleted = $status;
  }
}