<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\component;

interface IProcessStatus
{
  public function __construct($name);

  public function start($textStatus);

  public function finish($textStatus);

  public function broke();

  public function isRunning();

  public function isBraking();

  public function setTextStatus($textStatus);

  /**
   * @return string
   */
  public function getTextStatus();

  /**
   * @return \DateTime
   */
  public function getChangedTime();

  public function getName();

  public function setDescription($description);

  public function getDescription();
}