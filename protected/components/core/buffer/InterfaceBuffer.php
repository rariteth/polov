<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\buffer;

interface InterfaceBuffer
{
  public function __construct($maxSize);

  public function add($data);

  public function setOnFullEventHandler($callback, $callbackParameters = []);

  public function raiseEventOnFull();
}