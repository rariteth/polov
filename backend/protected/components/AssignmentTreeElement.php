<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class AssignmentTreeElement
 */
class AssignmentTreeElement extends ArrayObject implements ArrayAccess, JsonSerializable
{
  public function getIndex()
  {
    return $this->getIndexByElement($this);
  }

  public function getDepth()
  {
    return $this->getDepthByElement($this);
  }

  protected function getDepthByElement(AssignmentTreeElement $element)
  {
    if( empty($element['parent']) )
      return 1;

    return $this->getDepthByElement($element['parent']) + 1;
  }

  protected function getIndexByElement(AssignmentTreeElement $element)
  {
    $currentIndex = $element['type'].$element['id'];

    if( empty($element['parent']) )
      return $currentIndex;

    return implode('_', [$this->getIndexByElement($element['parent']), $currentIndex]);
  }

  public function jsonSerialize()
  {
    $array = $this->getArrayCopy();
    $array['children'] = array_map(function(AssignmentTreeElement $element) {
      $innerArray = $element->getArrayCopy();
      unset($innerArray['parent']);
      return $innerArray;
    }, $array['children']);

    unset($array['parent']);

    return $array;
  }
}