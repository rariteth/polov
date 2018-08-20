<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\imageMaker\command;

use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;

class Copy extends AbstractCommand implements ICommand
{
  private $from;

  private $to;

  public function __construct($from, $to)
  {
    $this->from = $from;
    $this->to = $to;
  }

  public function execute()
  {
    copy($this->from, $this->to);
  }
}