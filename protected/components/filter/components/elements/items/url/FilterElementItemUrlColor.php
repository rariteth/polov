<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\items\url;

class FilterElementItemUrlColor extends FilterElementItemUrlParameter
{
  public $notice;

  public function isDisabled()
  {
    return parent::isDisabled() || empty($this->notice);
  }

  public function getColor()
  {
    return $this->notice;
  }
}