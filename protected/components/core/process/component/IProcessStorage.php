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
   * @param ProcessStatus $processStatus
   */
  public function setProcessStatus(ProcessStatus $processStatus);

  /**
   * @return ProcessStatus|null
   */
  public function extractProcessStatus();

  public function commit();
}