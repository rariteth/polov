<?php
/**
 * @author Vladimir Utenkov <utenkov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.share.helpers
 */
class XmlHelper
{
  /**
   * @param $string
   *
   * @return string
   */
  public static function escape($string)
  {
    if( is_array($string) )
    {
      foreach($string as $key => $value)
      {
        $string[$key] = self::escape($value);
      }
    }

    return htmlspecialchars(trim($string));
  }

  /**
   * @param string $elementName
   * @param DOMElement $node
   *
   * @return string
   */
  public static function extractOne($elementName, $node)
  {
    $data = self::extract(array($elementName), $node);
    if( !empty($data) )
      return reset($data);

    return null;
  }

  /**
   * @param array $elements
   * @param DOMElement $node
   *
   * @return array
   */
  public static function extract(array $elements, $node)
  {
    if( !$node->hasChildNodes() )
      return array();

    $items = array();
    $fields = array();
    foreach($elements as $key => $field)
    {
      $items[$key] = null;
      $fields[$field] = $key;
    }

    /**
     * @var DOMElement $childNode
     */
    foreach($node->childNodes as $childNode)
    {
      if( $childNode->nodeType != XMLReader::ELEMENT )
        continue;

      if( isset($fields[$childNode->nodeName]) )
        $items[$fields[$childNode->nodeName]] = $childNode->nodeValue;
    }

    return $items;
  }

  /**
   * @param $elementName
   * @param DOMElement $node
   *
   * @return DOMElement|null
   */
  public static function findElement($elementName, $node)
  {
    /**
     * @var DOMElement $childNode
     */
    foreach($node->childNodes as $childNode)
    {
      if( $childNode->nodeType != XMLReader::ELEMENT )
        continue;

      if( $elementName == $childNode->nodeName )
        return $childNode;
    }

    return null;
  }

  public static function getElementsListFromParent($parentElementName, $attributes = array('id' => 'Ид', 'value' => 'Значение'), $node)
  {
    $elementsList = array();

    if( $parentNode = self::findElement($parentElementName, $node) )
    {
      foreach($parentNode->childNodes as $childNode)
      {
        if( $childNode->nodeType != XMLReader::ELEMENT )
          continue;

        $elementsList[] = self::extract($attributes, $childNode);
      }
    }

    return $elementsList;
  }

  public static function getElementFromParent($parentElementName, $attributes = array('id' => 'Ид', 'value' => 'Значение'), $node)
  {
    if( $parentNode = self::findElement($parentElementName, $node) )
    {
      return self::extract($attributes, $parentNode);
    }

    return array();
  }

  /**
   * @param DOMElement $node
   *
   * @return array
   */
  public static function extractList($node)
  {
    $items = array();

    foreach($node->childNodes as $childNode)
    {
      if( $childNode->nodeType != XMLReader::ELEMENT )
        continue;

      $items[] = array(
        'name' => $childNode->nodeName,
        'value' => $childNode->nodeValue
      );
    }

    return $items;
  }

  public static function extractFromList($inputArray, $name = 'name', $value = 'value', $findByName)
  {
    foreach($inputArray as $item)
    {
      $itemName = Arr::get($item, $name);
      $itemValue = Arr::get($item, $value);

      if( $itemName && $itemValue && $itemName == $findByName )
        return $itemValue;
    }

    return null;
  }
}