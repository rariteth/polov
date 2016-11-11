<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\ext\order\interfaces;


interface IStatus
{
  public function getId();

  public function setId($statusId);

  public function getStatusExport();

  public function setStatusExport($statusExport);

  /**
   * @return string
   */
  public function getStatusForUser();

  /**
   * @param string $statusForUser
   *
   * @return Status
   */
  public function setStatusForUser($statusForUser);

  /**
   * @return boolean
   */
  public function isDeleted();

  /**
   * @param boolean
   */
  public function setStatusDeleted($status);
}