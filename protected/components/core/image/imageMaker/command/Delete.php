<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\image\imageMaker\command;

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
    if( !file_exists($this->filePath) )
      throw  new \RuntimeException('Ошибка удаления файла '.$this->filePath.', файл не сеществует');
    unlink($this->filePath);
  }
}