<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\items;

class FilterElementVariantColor extends FilterElementVariant
{
  public function isDisabled()
  {
    return parent::isDisabled() || empty($this->notice);
  }

  public function getColor()
  {
    return $this->notice;
  }
}