<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\action;

class ImageActionFactory
{

  public function createImageAction($items)
  {
    return new FileAction();
  }

  public function createProductImageRecordAction($items)
  {

  }
}