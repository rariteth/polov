<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\component;

interface IProcessStorage
{
  public function __construct($processName);

  /**
   * @param IProcessStatus $processStatus
   */
  public function setProcessStatus(IProcessStatus $processStatus);

  /**
   * @return IProcessStatus|null
   */
  public function extractProcessStatus();

  public function commit();
}