<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\csv;

use Throwable;

class OpenFileException extends \Exception
{
  protected $filePath;

  public function __construct(string $message = "", int $code = 0, Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }

  public function setFileName($filePath)
  {
    $this->filePath = $filePath;

    return $this;
  }

  public function getFilePath()
  {
    return $this->filePath;
  }
}