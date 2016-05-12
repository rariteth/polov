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
}