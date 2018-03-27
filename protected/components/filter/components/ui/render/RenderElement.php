<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\ui\render;

use argilla\filter\components\elements\FilterElement;

class RenderElement implements InterfaceFilterRender
{
  protected $mobileRender;

  public function __construct(FilterElement $element)
  {
    $this->mobileRender = new MobileElementRender($element);
  }

  public function desktop()
  {

  }

  public function mobile()
  {
    return $this->mobileRender;
  }
}