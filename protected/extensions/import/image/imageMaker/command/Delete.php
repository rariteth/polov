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

class Delete extends AbstractCommand implements ICommand
{
  private $filePath;

  public function __construct($filePath)
  {
    $this->filePath = $filePath;
  }

  public function execute()
  {
    unlink($this->filePath);
  }
}