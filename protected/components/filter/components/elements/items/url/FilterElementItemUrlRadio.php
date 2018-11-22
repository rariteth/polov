<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\items\url;

class FilterElementItemUrlRadio extends FilterElementItemUrl
{
  protected function getParamList()
  {
    return \Arr::mergeAssoc($this->getFilter()->getState()->toArray(), [$this->parent->id => $this->id]);
  }
}