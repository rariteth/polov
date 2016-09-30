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
   * @param DOMElement|DOMNode $node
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
   * Возврвщает значения $elements первого уровня из $node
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
   *
   * Возвращает список атрибутов 3-го уровня
   * @param $parentElementName
   * @param array $attributes
   * @param $node
   *
   * @return array
   *
   * Пример:
   * XmlHelper::getElementsListFromParent('ЗначенияСвойств', array('id' => 'Ид', 'value' => 'Значение'), $node)
   * вернет array(0 => array('id' => '82e54090-7163-11e4-80fc-448a5b5dd583', 'value' => 'EUROFIT Encore ECU 7'))
   * из:
   * <ЗначенияСвойств>
   *   <ЗначенияСвойства>
   *     <Ид>82e54090-7163-11e4-80fc-448a5b5dd583</Ид>
   *     <Значение>EUROFIT Encore ECU 7</Значение>
   *  </ЗначенияСвойства>
   * </ЗначенияСвойств>
   */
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

  public static function writeProperties(XMLWriter $writer, $properties = [], $containerName = 'ЗначениеРеквизита', $elementName = 'Наименование', $elementValue = 'Значение')
  {
    foreach($properties as $name => $value)
    {
      $writer->startElement($containerName);
      $writer->writeElement($elementName, $name);
      $writer->writeElement($elementValue, $value);
      $writer->endElement();
    }
  }

  public static function writeGroupProperties(XMLWriter $writer, $properties = [], $group = 'ЗначенияРеквизитов', $containerName = 'ЗначениеРеквизита', $elementName = 'Наименование', $elementValue = 'Значение')
  {
    $writer->startElement($group);
    self::writeProperties($writer, $properties, $containerName, $elementName);
    $writer->endElement();
  }

  /**
   * @param $string
   *
   * @return string
   */
  public static function htmlentities($string)
  {
    $string = strip_tags($string);
    $string = html_entity_decode($string, ENT_QUOTES | ENT_HTML401);
    $string = htmlentities($string, ENT_QUOTES | ENT_XML1);
    return $string;
  }

  /**
   * @param $sid
   * @param $tid
   * @param $cid
   * @param $bid
   *
   * @return string
   */
  public static function getCategoryId($sid, $tid, $cid, $bid = null)
  {
    return empty($bid) ? sprintf("1%'.05d%'.05d%'.05d", $sid, $tid, $cid) : $bid;
  }
}