<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractReaderConfig
{
  protected $partSize;

  public function setPartSize($partSize)
  {
    $this->partSize = $partSize;
  }

  public function getPartSize()
  {
    return $this->partSize;
  }

}