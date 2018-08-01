<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\imageMaker\actions;

class Resize
{
  public $w;

  public $h;

  public function __construct($w, $h)
  {
    $this->w = $w;
    $this->h = $h;
  }
}