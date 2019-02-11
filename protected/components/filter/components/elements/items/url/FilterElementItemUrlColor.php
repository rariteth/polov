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

  /**
   * Получает аттрибут background-image или background-color
   * @return string
   */
  public function getColorAttribute()
  {
    $relativeImagePath = '/'.ltrim($this->notice, '/');
    if( !empty($this->notice) && !strpos($this->notice, '#') && file_exists(\GlobalConfig::instance()->rootPath.$relativeImagePath) )
    {
      return 'background-image: url(\''.$relativeImagePath.'\')';
    }
    else
    {
      return 'background-color: '.$this->notice;
    }
  }
}