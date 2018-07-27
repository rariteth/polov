<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ExchangeErrorException extends CException
{
  protected $detailedMessage;

  public function __construct($message, $code = 500, Exception $previous = null)
  {
    $this->detailedMessage = $message;
    parent::__construct("failure\n".$message, $code, $previous);
  }

  public function getDetailsMessage()
  {
    return $this->detailedMessage;
  }
}